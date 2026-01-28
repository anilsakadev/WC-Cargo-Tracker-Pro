<?php
declare(strict_types=1);

namespace WCCargoTracker\Admin;

/**
 * Class BulkUpload
 *
 * Handles CSV bulk upload for tracking numbers.
 */
class BulkUpload
{
    /**
     * Dangerous CSV injection characters.
     *
     * @var array
     */
    private const CSV_INJECTION_CHARS = ['=', '+', '-', '@', "\t", "\r", "\n"];

    /**
     * Initialize hooks.
     *
     * @return void
     */
    public static function init(): void
    {
        add_action('admin_post_wc_cargo_tracker_download_sample', [__CLASS__, 'download_sample_csv']);
    }

    /**
     * Sanitize a value to prevent CSV formula injection.
     * Prefixes dangerous characters with a single quote to neutralize them.
     *
     * @param string $value The value to sanitize.
     * @return string Sanitized value.
     */
    private static function sanitize_csv_value(string $value): string
    {
        $value = trim($value);

        if (empty($value)) {
            return '';
        }

        // Check if the first character is dangerous
        $first_char = substr($value, 0, 1);
        if (in_array($first_char, self::CSV_INJECTION_CHARS, true)) {
            // Prefix with single quote to neutralize the formula
            return "'" . $value;
        }

        return $value;
    }

    /**
     * Validate tracking number format.
     * Only allows alphanumeric characters and common separators.
     *
     * @param string $tracking_number The tracking number to validate.
     * @return bool True if valid, false otherwise.
     */
    private static function is_valid_tracking_number(string $tracking_number): bool
    {
        if (empty($tracking_number)) {
            return false;
        }

        // Allow only alphanumeric, hyphens, underscores, and spaces
        // Max length 50 characters (reasonable for tracking numbers)
        if (!preg_match('/^[a-zA-Z0-9\-_\s]{1,50}$/', $tracking_number)) {
            return false;
        }

        return true;
    }

    /**
     * Validate provider key format.
     * Only allows lowercase alphanumeric and underscores.
     *
     * @param string $provider_key The provider key to validate.
     * @return bool True if valid, false otherwise.
     */
    private static function is_valid_provider_key(string $provider_key): bool
    {
        if (empty($provider_key)) {
            return false;
        }

        // Provider keys should be lowercase alphanumeric with underscores
        if (!preg_match('/^[a-z0-9_]{1,30}$/', $provider_key)) {
            return false;
        }

        return true;
    }

    /**
     * Render the bulk upload page.
     *
     * @return void
     */
    public static function render_page(): void
    {
        self::process_upload();

        $sample_url = admin_url('admin-post.php?action=wc_cargo_tracker_download_sample');
        ?>
        <div class="wrap">
            <h1>
                <?php esc_html_e('Bulk Upload', 'wc-cargo-tracker'); ?>
            </h1>

            <div class="card" style="max-width: 600px; padding: 20px; margin-top: 20px;">
                <h3>
                    <?php esc_html_e('Upload CSV File', 'wc-cargo-tracker'); ?>
                </h3>
                <p>
                    <?php esc_html_e('Please upload a CSV file in the following format:', 'wc-cargo-tracker'); ?>
                    <code>order_id, provider_key, tracking_number</code>
                </p>
                <p>
                    <a href="<?php echo esc_url($sample_url); ?>" class="button">
                        <?php esc_html_e('Download Sample CSV Template', 'wc-cargo-tracker'); ?>
                    </a>
                </p>

                <hr>

                <form method="post" enctype="multipart/form-data">
                    <?php wp_nonce_field('wc_cargo_tracker_bulk_upload', '_wpnonce'); ?>
                    <p>
                        <input type="file" name="csv_file" accept=".csv" required>
                    </p>
                    <?php submit_button(__('Upload and Process', 'wc-cargo-tracker'), 'primary', 'upload_csv'); ?>
                </form>
            </div>
        </div>
        <?php
    }

    /**
     * Process the uploaded CSV file.
     *
     * @return void
     */
    private static function process_upload(): void
    {
        if (!isset($_POST['upload_csv'])) {
            return;
        }

        if (!isset($_POST['_wpnonce']) || !wp_verify_nonce($_POST['_wpnonce'], 'wc_cargo_tracker_bulk_upload')) {
            wp_die(__('Security verification failed.', 'wc-cargo-tracker'));
        }

        if (empty($_FILES['csv_file']['tmp_name'])) {
            echo '<div class="error notice"><p>' . esc_html__('Please select a file.', 'wc-cargo-tracker') . '</p></div>';
            return;
        }

        $file = $_FILES['csv_file'];
        $file_type = wp_check_filetype($file['name']);

        if ($file_type['ext'] !== 'csv') {
            // Second check using mime type if possible, usually csv mime is text/csv or text/plain
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime_type = finfo_file($finfo, $file['tmp_name']);
            finfo_close($finfo);

            $allowed_mimes = ['text/csv', 'text/plain', 'application/vnd.ms-excel'];
            if (!in_array($mime_type, $allowed_mimes, true)) {
                echo '<div class="error notice"><p>' . esc_html__('Invalid file format. Please upload a CSV file.', 'wc-cargo-tracker') . '</p></div>';
                return;
            }
        }

        $handle = fopen($file['tmp_name'], 'r');
        if ($handle === false) {
            echo '<div class="error notice"><p>' . esc_html__('Could not read file.', 'wc-cargo-tracker') . '</p></div>';
            return;
        }

        $row = 0;
        $success_count = 0;
        $errors = [];

        while (($data = fgetcsv($handle, 1000, ",")) !== false) {
            $row++;

            // Skip header if it looks like header
            if ($row === 1 && !is_numeric($data[0])) {
                continue;
            }

            if (count($data) < 3) {
                $errors[] = sprintf(__('Row %d: Missing column.', 'wc-cargo-tracker'), $row);
                continue;
            }

            // Sanitize CSV values to prevent formula injection
            $raw_order_id        = self::sanitize_csv_value((string) $data[0]);
            $raw_tracking_number = self::sanitize_csv_value((string) $data[1]);
            $raw_provider_key    = self::sanitize_csv_value((string) $data[2]);

            $order_id        = absint($raw_order_id);
            $tracking_number = sanitize_text_field($raw_tracking_number);
            $provider_key    = sanitize_text_field($raw_provider_key);

            // Strict validation for order ID
            if (!$order_id || $order_id <= 0) {
                $errors[] = sprintf(__('Row %d: Invalid order ID.', 'wc-cargo-tracker'), $row);
                continue;
            }

            // Strict validation for provider key
            if (!preg_match('/^[a-z0-9_]{1,30}$/', $provider_key)) {
                $errors[] = sprintf(__('Row %d: Invalid provider key format. Use lowercase letters, numbers, and underscores only.', 'wc-cargo-tracker'), $row);
                continue;
            }

            // Strict validation for tracking number
            if (!self::is_valid_tracking_number($tracking_number)) {
                $errors[] = sprintf(__('Row %d: Invalid tracking number format. Use alphanumeric characters, hyphens, and underscores only.', 'wc-cargo-tracker'), $row);
                continue;
            }

            $order = wc_get_order($order_id);
            if (!$order) {
                $errors[] = sprintf(__('Row %d: Order not found (ID: %d).', 'wc-cargo-tracker'), $row, $order_id);
                continue;
            }

            try {
                // Update Meta (values already validated and sanitized)
                $order->update_meta_data('_cargo_provider', $provider_key);
                $order->update_meta_data('_tracking_number', $tracking_number);

                // Update Status to Shipped
                // This triggers 'woocommerce_order_status_wc-shipped' action which our SMSManager hooks into.
                // It also triggers emails if configured.
                $order->update_status('wc-shipped', __('Shipping info added via bulk upload.', 'wc-cargo-tracker'));

                $order->save();
                $success_count++;

            } catch (\Exception $e) {
                $errors[] = sprintf(__('Row %d: Error - %s', 'wc-cargo-tracker'), $row, $e->getMessage());
            }
        }

        fclose($handle);

        if ($success_count > 0) {
            echo '<div class="updated notice"><p>' . sprintf(__('Successfully processed orders: %d', 'wc-cargo-tracker'), $success_count) . '</p></div>';
        }

        if (!empty($errors)) {
            echo '<div class="error notice"><p>' . __('Errors occurred in some rows:', 'wc-cargo-tracker') . '</p><ul>';
            foreach ($errors as $error) {
                echo '<li>' . esc_html($error) . '</li>';
            }
            echo '</ul></div>';
        }
    }

    /**
     * Download sample CSV file.
     *
     * @return void
     */
    public static function download_sample_csv(): void
    {
        // Check permissions? Usually admin_post hooks are open but we can check cap
        if (!current_user_can('manage_woocommerce')) {
            wp_die(__('You do not have permission.', 'wc-cargo-tracker'));
        }

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=sample_shipping_upload.csv');

        $output = fopen('php://output', 'w');
        fputcsv($output, ['order_id', 'tracking_number', 'provider_key']);
        fputcsv($output, ['101', '000000001', 'yurtici']);
        fputcsv($output, ['102', '000000002', 'aras']);
        fputcsv($output, ['103', '000000003', 'dhl']);
        fclose($output);
        exit;
    }
}
