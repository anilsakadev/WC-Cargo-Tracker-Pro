<?php
declare(strict_types=1);

namespace WCCargoTracker\Admin\Tabs;

use WCCargoTracker\Providers\ProviderLibrary;

/**
 * Class ProvidersTab
 *
 * Handles the Shipping Providers tab with SSRF protection.
 */
class ProvidersTab
{
    /**
     * Validate tracking URL to prevent SSRF attacks.
     *
     * @param string $url The URL to validate.
     * @return bool|string True if valid, error message string if invalid.
     */
    private static function validate_tracking_url(string $url): bool|string
    {
        // Must contain the tracking number placeholder
        if (strpos($url, '{tracking_number}') === false) {
            return __('URL must contain {tracking_number} placeholder.', 'wc-cargo-tracker');
        }

        // Temporarily replace placeholder for URL validation
        $test_url = str_replace('{tracking_number}', '12345', $url);

        // Check URL format
        if (!filter_var($test_url, FILTER_VALIDATE_URL)) {
            return __('Invalid URL format.', 'wc-cargo-tracker');
        }

        // Parse URL components
        $parsed = wp_parse_url($test_url);
        if (!$parsed || empty($parsed['host'])) {
            return __('Could not parse URL.', 'wc-cargo-tracker');
        }

        // Only allow http and https protocols
        $scheme = strtolower($parsed['scheme'] ?? '');
        if (!in_array($scheme, ['http', 'https'], true)) {
            return __('Only HTTP and HTTPS protocols are allowed.', 'wc-cargo-tracker');
        }

        // SSRF Protection: Block internal/private IPs
        $host = strtolower($parsed['host']);

        // Block localhost variants
        $blocked_hosts = ['localhost', '127.0.0.1', '::1', '0.0.0.0'];
        if (in_array($host, $blocked_hosts, true)) {
            return __('Internal URLs are not allowed.', 'wc-cargo-tracker');
        }

        // Check for .local domains
        if (str_ends_with($host, '.local') || str_ends_with($host, '.localhost')) {
            return __('Local domain URLs are not allowed.', 'wc-cargo-tracker');
        }

        // Resolve hostname to IP and check for private ranges
        $ip = gethostbyname($host);
        if ($ip !== $host) {
            // Check private IP ranges
            if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) === false) {
                return __('URLs pointing to internal/private IPs are not allowed.', 'wc-cargo-tracker');
            }
        }

        // Additional check with wp_http_validate_url
        if (function_exists('wp_http_validate_url')) {
            $validated = wp_http_validate_url($test_url);
            if (!$validated) {
                return __('URL failed security validation.', 'wc-cargo-tracker');
            }
        }

        return true;
    }

    /**
     * Render the page content.
     *
     * @return void
     */
    public static function render_page(): void
    {
        self::handle_actions();

        $defaults = ProviderLibrary::get_all();
        $customs = get_option('wc_cargo_tracker_custom_providers', []);
        if (!is_array($customs)) {
            $customs = [];
        }

        // Edit Mode Pre-fill
        $edit_key = isset($_GET['edit_key']) ? sanitize_text_field($_GET['edit_key']) : '';
        $edit_name = '';
        $edit_url = '';

        if ($edit_key && isset($customs[$edit_key])) {
            $edit_name = $customs[$edit_key]['label'];
            $edit_url = $customs[$edit_key]['url'];
        }

        ?>
        <div class="card" style="margin-top: 20px; padding: 20px; max-width: 800px;">
            <h3>
                <?php echo $edit_key ? esc_html__('Edit Shipping Provider', 'wc-cargo-tracker') : esc_html__('Add New Shipping Provider', 'wc-cargo-tracker'); ?>
            </h3>
            <form method="post">
                <?php wp_nonce_field('wc_cargo_tracker_add_provider', '_wpnonce'); ?>
                <?php if ($edit_key): ?>
                    <input type="hidden" name="editing_provider_key" value="<?php echo esc_attr($edit_key); ?>">
                <?php endif; ?>

                <table class="form-table">
                    <tr>
                        <th><label for="provider_name"><?php esc_html_e('Provider Name', 'wc-cargo-tracker'); ?></label></th>
                        <td>
                            <input type="text" name="provider_name" id="provider_name" class="regular-text" required
                                value="<?php echo esc_attr($edit_name); ?>">
                        </td>
                    </tr>
                    <tr>
                        <th><label for="provider_url"><?php esc_html_e('Tracking URL', 'wc-cargo-tracker'); ?></label></th>
                        <td>
                            <input type="url" name="provider_url" id="provider_url" class="large-text" required
                                placeholder="https://site.com/track?id={tracking_number}"
                                value="<?php echo esc_attr($edit_url); ?>">
                            <p class="description">
                                <?php esc_html_e('Use {tracking_number} where the tracking number should appear. Example: https://carrier.com/?track={tracking_number}', 'wc-cargo-tracker'); ?>
                            </p>
                        </td>
                    </tr>
                </table>
                <?php submit_button($edit_key ? __('Update', 'wc-cargo-tracker') : __('Add', 'wc-cargo-tracker'), 'primary', 'add_provider'); ?>
                <?php if ($edit_key): ?>
                    <a href="<?php echo esc_url(admin_url('admin.php?page=wc-cargo-tracker&tab=providers')); ?>"
                        class="button"><?php esc_html_e('Cancel', 'wc-cargo-tracker'); ?></a>
                <?php endif; ?>
            </form>
        </div>

        <div class="card" style="margin-top: 20px; padding: 0; max-width: 800px; overflow: hidden;">
            <table class="wp-list-table widefat fixed striped table-view-list">
                <thead>
                    <tr>
                        <th><?php esc_html_e('Provider', 'wc-cargo-tracker'); ?></th>
                        <th><?php esc_html_e('Tracking URL Template', 'wc-cargo-tracker'); ?></th>
                        <th style="width: 150px;"><?php esc_html_e('Action', 'wc-cargo-tracker'); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Render Defaults
                    foreach ($defaults as $key => $data) {
                        echo '<tr>';
                        echo '<td><strong>' . esc_html($data['label']) . '</strong> <span class="description">(' . esc_html__('Default', 'wc-cargo-tracker') . ')</span></td>';
                        echo '<td><code>' . esc_html($data['url']) . '</code></td>';
                        echo '<td><span class="dashicons dashicons-lock" title="' . esc_attr__('Not editable', 'wc-cargo-tracker') . '"></span></td>';
                        echo '</tr>';
                    }

                    // Render Customs
                    foreach ($customs as $key => $data) {
                        $delete_url = admin_url('admin.php?page=wc-cargo-tracker&tab=providers&action=delete&key=' . $key . '&_wpnonce=' . wp_create_nonce('delete_provider_' . $key));
                        $edit_url = admin_url('admin.php?page=wc-cargo-tracker&tab=providers&edit_key=' . $key);

                        echo '<tr>';
                        echo '<td>' . esc_html($data['label']) . ' <span class="description">(' . esc_html__('Custom', 'wc-cargo-tracker') . ')</span></td>';
                        echo '<td><code>' . esc_html($data['url']) . '</code></td>';
                        echo '<td>';
                        echo '<a href="' . esc_url($edit_url) . '" class="button button-small">' . esc_html__('Edit', 'wc-cargo-tracker') . '</a> ';
                        echo '<a href="' . esc_url($delete_url) . '" class="button button-small button-link-delete" onclick="return confirm(\'' . esc_js(__('Are you sure you want to delete?', 'wc-cargo-tracker')) . '\');">' . esc_html__('Delete', 'wc-cargo-tracker') . '</a>';
                        echo '</td>';
                        echo '</tr>';
                    }
                    ?>
                </tbody>
            </table>
        </div>
        <?php
    }

    /**
     * Handle Add/Edit/Delete actions.
     *
     * @return void
     */
    private static function handle_actions(): void
    {
        // Add/Edit Provider
        if (isset($_POST['add_provider']) && check_admin_referer('wc_cargo_tracker_add_provider')) {
            $name = sanitize_text_field($_POST['provider_name']);
            // Use sanitize_text_field to preserve {tracking_number} placeholder
            $url = sanitize_text_field($_POST['provider_url']);
            $editing_key = isset($_POST['editing_provider_key']) ? sanitize_text_field($_POST['editing_provider_key']) : '';

            // Validate provider name
            if (empty($name)) {
                echo '<div class="error notice is-dismissible"><p>' . esc_html__('Provider name is required.', 'wc-cargo-tracker') . '</p></div>';
                return;
            }

            // Validate provider name length
            if (strlen($name) > 50) {
                echo '<div class="error notice is-dismissible"><p>' . esc_html__('Provider name must be 50 characters or less.', 'wc-cargo-tracker') . '</p></div>';
                return;
            }

            // Validate URL with SSRF protection
            if (empty($url)) {
                echo '<div class="error notice is-dismissible"><p>' . esc_html__('Tracking URL is required.', 'wc-cargo-tracker') . '</p></div>';
                return;
            }

            $url_validation = self::validate_tracking_url($url);
            if ($url_validation !== true) {
                echo '<div class="error notice is-dismissible"><p>' . esc_html($url_validation) . '</p></div>';
                return;
            }

            $customs = get_option('wc_cargo_tracker_custom_providers', []);
            if (!is_array($customs)) {
                $customs = [];
            }

            // If editing, use existing key. If new, generate.
            if ($editing_key && isset($customs[$editing_key])) {
                $key = $editing_key;
            } else {
                $key = sanitize_title($name);
                if (isset($customs[$key])) {
                    $key .= '_' . time(); // Avoid collision
                }
            }

            $customs[$key] = [
                'label' => $name,
                'url' => $url
            ];

            update_option('wc_cargo_tracker_custom_providers', $customs);

            // Clear query args to exit edit mode visual
            if ($editing_key) {
                echo '<div class="updated notice is-dismissible"><p>' . esc_html__('Shipping provider updated.', 'wc-cargo-tracker') . '</p></div>';
            } else {
                echo '<div class="updated notice is-dismissible"><p>' . esc_html__('Shipping provider added.', 'wc-cargo-tracker') . '</p></div>';
            }
        }

        // Delete Provider
        if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['key']) && isset($_GET['_wpnonce'])) {
            $key = sanitize_text_field($_GET['key']);
            if (wp_verify_nonce($_GET['_wpnonce'], 'delete_provider_' . $key)) {
                $customs = get_option('wc_cargo_tracker_custom_providers', []);
                if (isset($customs[$key])) {
                    unset($customs[$key]);
                    update_option('wc_cargo_tracker_custom_providers', $customs);
                    echo '<div class="updated notice is-dismissible"><p>' . esc_html__('Shipping provider deleted.', 'wc-cargo-tracker') . '</p></div>';
                }
            }
        }
    }
}
