<?php
declare(strict_types=1);

namespace WCCargoTracker\Admin;

use WCCargoTracker\ProviderFactory;

/**
 * Class OrderMetaBox
 *
 * Handles the custom meta box for order shipping details.
 */
class OrderMetaBox
{

    /**
     * Initialize the meta box functionality.
     *
     * @return void
     */
    public static function init(): void
    {
        add_action('add_meta_boxes', [__CLASS__, 'add_meta_box']);
        add_action('woocommerce_process_shop_order_meta', [__CLASS__, 'save_meta_box'], 999);
        add_action('wp_ajax_wc_cargo_tracker_send_test_notification', [__CLASS__, 'handle_test_notification']);
        add_action('wp_ajax_wc_cargo_tracker_refresh_nonce', [__CLASS__, 'handle_nonce_refresh']);
        add_action('admin_notices', [__CLASS__, 'display_debug_notice']);
        add_action('admin_enqueue_scripts', [__CLASS__, 'enqueue_admin_scripts']);
    }

    /**
     * Handle nonce refresh AJAX request.
     * Provides a fresh nonce for long-running admin sessions.
     *
     * @return void
     */
    public static function handle_nonce_refresh(): void
    {
        // Verify current user can manage orders
        if (!current_user_can('manage_woocommerce')) {
            wp_send_json_error(['message' => 'Unauthorized'], 403);
        }

        // Generate fresh nonce
        wp_send_json_success([
            'nonce' => wp_create_nonce('wc_cargo_tracker_test_nonce'),
            'expires_in' => DAY_IN_SECONDS, // WordPress nonces are valid for 24 hours
        ]);
    }

    /**
     * Enqueue admin scripts with localized data for security.
     *
     * @param string $hook The current admin page hook.
     * @return void
     */
    public static function enqueue_admin_scripts(string $hook): void
    {
        // Only load on order edit pages
        $screen = get_current_screen();
        if (!$screen || !in_array($screen->id, ['shop_order', 'woocommerce_page_wc-orders'])) {
            return;
        }

        // Get the order ID from context
        $order_id = 0;
        if (isset($_GET['id'])) {
            $order_id = absint($_GET['id']);
        } elseif (isset($_GET['post'])) {
            $order_id = absint($_GET['post']);
        }

        // Register a minimal script handle for wp_localize_script
        wp_register_script(
            'wc-cargo-tracker-order',
            '', // No external file, we'll use inline script
            ['jquery'],
            defined('WCCARGO_VERSION') ? WCCARGO_VERSION : '1.0.0',
            true
        );

        // Localize script data securely
        wp_localize_script('wc-cargo-tracker-order', 'wcCargoTrackerData', [
            'ajaxUrl' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('wc_cargo_tracker_test_nonce'),
            'orderId' => $order_id,
            'i18n' => [
                'sending' => __('Sending...', 'wc-cargo-tracker'),
                'success' => __('Success', 'wc-cargo-tracker'),
                'error' => __('Error', 'wc-cargo-tracker'),
            ]
        ]);

        wp_enqueue_script('wc-cargo-tracker-order');

        // Add inline script with nonce refresh
        $inline_script = "
            jQuery(document).ready(function($) {
                // Nonce refresh interval (30 minutes)
                var NONCE_REFRESH_INTERVAL = 30 * 60 * 1000;

                // Function to refresh nonce
                function refreshNonce() {
                    $.ajax({
                        url: wcCargoTrackerData.ajaxUrl,
                        type: 'POST',
                        data: {
                            action: 'wc_cargo_tracker_refresh_nonce'
                        },
                        success: function(response) {
                            if (response.success && response.data.nonce) {
                                wcCargoTrackerData.nonce = response.data.nonce;
                                console.log('WC Cargo Tracker: Nonce refreshed');
                            }
                        }
                    });
                }

                // Schedule periodic nonce refresh
                setInterval(refreshNonce, NONCE_REFRESH_INTERVAL);

                // Send test notification handler
                $('#wc_cargo_tracker_test_btn').on('click', function() {
                    var btn = $(this);
                    var msgSpan = $('#wc_cargo_tracker_test_msg');

                    btn.prop('disabled', true);
                    msgSpan.text(wcCargoTrackerData.i18n.sending);

                    $.ajax({
                        url: wcCargoTrackerData.ajaxUrl,
                        type: 'POST',
                        data: {
                            action: 'wc_cargo_tracker_send_test_notification',
                            order_id: wcCargoTrackerData.orderId,
                            security: wcCargoTrackerData.nonce
                        },
                        success: function(response) {
                            if (response.success) {
                                msgSpan.text('✅ ' + response.data).css('color', '#46b450');
                            } else {
                                msgSpan.text('❌ ' + response.data).css('color', '#dc3232');
                                // If nonce expired, refresh it
                                if (response.data && response.data.indexOf('nonce') > -1) {
                                    refreshNonce();
                                }
                            }
                        },
                        error: function(xhr) {
                            msgSpan.text('❌ ' + wcCargoTrackerData.i18n.error).css('color', '#dc3232');
                            // Refresh nonce on 403 error (likely expired)
                            if (xhr.status === 403) {
                                refreshNonce();
                            }
                        },
                        complete: function() {
                            btn.prop('disabled', false);
                            setTimeout(function() {
                                msgSpan.text('').css('color', '');
                            }, 3000);
                        }
                    });
                });
            });
        ";

        wp_add_inline_script('wc-cargo-tracker-order', $inline_script);
    }

    /**
     * Handle Manual Test Notification AJAX.
     */
    public static function handle_test_notification(): void
    {
        check_ajax_referer('wc_cargo_tracker_test_nonce', 'security');

        if (!current_user_can('manage_woocommerce')) {
            wp_send_json_error(__('Unauthorized action.', 'wc-cargo-tracker'));
        }

        $order_id = isset($_POST['order_id']) ? absint($_POST['order_id']) : 0;
        if (!$order_id) {
            wp_send_json_error(__('Order ID not found.', 'wc-cargo-tracker'));
        }

        // Trigger SMS with Force=true
        \WCCargoTracker\SMS\SMSManager::trigger_sms_on_shipped($order_id, true);

        // Return success message depending on mode
        $test_mode = get_option('wc_cargo_tracker_sms_test_mode') === 'yes';
        $msg = $test_mode ? __('Test log saved.', 'wc-cargo-tracker') : __('SMS sent.', 'wc-cargo-tracker');

        wp_send_json_success($msg);
    }

    /**
     * Register the meta box.
     *
     * @return void
     */
    public static function add_meta_box(): void
    {
        $screens = ['shop_order', 'woocommerce_page_wc-orders'];

        foreach ($screens as $screen) {
            add_meta_box(
                'wc_cargo_tracker_meta_box',
                __('Cargo Tracking', 'wc-cargo-tracker'),
                [__CLASS__, 'render_meta_box'],
                $screen,
                'side',
                'default'
            );
        }
    }

    /**
     * Render the meta box content.
     *
     * @param \WP_Post|\WC_Order $post_or_order_object The post object or order object.
     * @return void
     */
    public static function render_meta_box($post_or_order_object): void
    {
        // HPOS compatibility: argument might be WP_Post or WC_Order depending on context,
        // but typically add_meta_box callback receives WP_Post in legacy.
        // In HPOS, it receives the object being edited.

        $order = ($post_or_order_object instanceof \WC_Order) ? $post_or_order_object : wc_get_order($post_or_order_object->ID);

        if (!$order) {
            return;
        }

        $current_provider = $order->get_meta('_cargo_provider');
        $tracking_number = $order->get_meta('_tracking_number');

        // Get providers dynamically using Factory
        $providers = self::get_providers();

        // Nonce field for security
        wp_nonce_field('wc_cargo_tracker_save_data', 'wc_cargo_tracker_nonce');

        // CSS for Stripe-like fields
        $input_style = 'width:100%; padding: 8px 12px; margin-top: 4px; border: 1px solid #dcdcde; border-radius: 4px; font-size: 14px; box-shadow: 0 1px 2px rgba(0,0,0,0.05); transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;';
        $label_style = 'font-weight: 600; color: #3c434a; font-size: 13px; margin-bottom: 2px; display: block;';
        ?>
        <div style="padding: 12px 0;">
            <p style="margin-bottom: 16px;">
                <label for="wc_cargo_tracker_provider"
                    style="<?php echo esc_attr($label_style); ?>"><?php esc_html_e('Shipping Provider', 'wc-cargo-tracker'); ?></label>
                <select name="wc_cargo_tracker_provider" id="wc_cargo_tracker_provider"
                    style="<?php echo esc_attr($input_style); ?>; height: 40px;">
                    <option value=""><?php esc_html_e('Select...', 'wc-cargo-tracker'); ?></option>
                    <?php foreach ($providers as $key => $label): ?>
                        <option value="<?php echo esc_attr($key); ?>" <?php selected($current_provider, $key); ?>>
                            <?php echo esc_html($label); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </p>

            <p style="margin-bottom: 20px;">
                <label for="wc_cargo_tracker_number"
                    style="<?php echo esc_attr($label_style); ?>"><?php esc_html_e('Tracking Number', 'wc-cargo-tracker'); ?></label>
                <input type="text" name="wc_cargo_tracker_number" id="wc_cargo_tracker_number"
                    value="<?php echo esc_attr($tracking_number); ?>" style="<?php echo esc_attr($input_style); ?>"
                    placeholder="e.g. 1234567890">
            </p>

            <div style="display: flex; gap: 10px; align-items: center;">
                <button type="button" id="wc_cargo_tracker_test_btn" class="button button-secondary"
                    style="border-radius: 4px;"><?php esc_html_e('Send Test Notification', 'wc-cargo-tracker'); ?></button>
                <span id="wc_cargo_tracker_test_msg" style="font-size: 12px; font-weight: 500;"></span>
            </div>
        </div>
        <?php
        // JavaScript is now properly enqueued via enqueue_admin_scripts() with wp_localize_script
    }

    /**
     * Save the meta box data.
     *
     * @param int $post_id The post ID.
     * @return void
     */
    public static function save_meta_box(int $post_id): void
    {
        // Prevent infinite loop / recursion
        static $saving = false;
        if ($saving) {
            return;
        }
        $saving = true;

        if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
            $saving = false;
            return;
        }

        // Debug Entry
        error_log("WCCargoTracker: save_meta_box fired for ID: $post_id");

        // Check if our nonce is set.
        if (!isset($_POST['wc_cargo_tracker_nonce'])) {
            $saving = false;
            return;
        }

        // Verify that the nonce is valid.
        if (!wp_verify_nonce($_POST['wc_cargo_tracker_nonce'], 'wc_cargo_tracker_save_data')) {
            error_log("WCCargoTracker: Nonce verification failed.");
            $saving = false;
            return;
        }

        // Check permissions
        if (!current_user_can('edit_post', $post_id) && !current_user_can('edit_shop_order', $post_id)) {
            error_log("WCCargoTracker: Permission denied.");
            $saving = false;
            return;
        }

        $order = wc_get_order($post_id);
        if (!$order) {
            error_log("WCCargoTracker: Order not found.");
            $saving = false;
            return;
        }

        // Get and sanitize inputs
        $provider = isset($_POST['wc_cargo_tracker_provider']) ? sanitize_text_field($_POST['wc_cargo_tracker_provider']) : '';
        $tracking_number = isset($_POST['wc_cargo_tracker_number']) ? sanitize_text_field($_POST['wc_cargo_tracker_number']) : '';

        // Update meta data (staged)
        $order->update_meta_data('_cargo_provider', $provider);
        $order->update_meta_data('_tracking_number', $tracking_number);

        if (!empty($tracking_number)) {
            error_log('Kargo No Degisti: ' . $tracking_number);
        }

        $current_status = $order->get_status();
        error_log("WCCargoTracker: Tracking={$tracking_number} | Provider={$provider} | Current Status={$current_status}");

        // Smart Status Automation
        $eligible_statuses = ['processing', 'pending', 'on-hold', 'wc-processing', 'wc-pending', 'wc-on-hold'];

        if (!empty($tracking_number) && !empty($provider)) {
            // Check eligibility
            if (in_array($current_status, $eligible_statuses) || $current_status === 'auto-draft') {
                error_log("WCCargoTracker: Conditions met. Updating status to 'wc-shipped'");

                $order->set_status('wc-shipped', __('Shipping provider selected and tracking number entered. Order status automatically changed to "Shipped".', 'wc-cargo-tracker'));

                set_transient('wc_cargo_tracker_debug_notice_' . $post_id, 'DEBUG: Order status changed to Shipped and log written', 45);
            }
        }

        // Final Save
        $order->save();
        $saving = false;

        // Manual SMS Trigger (Moved outside saving lock to ensure it runs)
        // Passes 'true' to force log in test mode even if constraints exist
        \WCCargoTracker\SMS\SMSManager::trigger_sms_on_shipped($post_id, true);
    }

    /**
     * Get available providers dynamically.
     *
     * @return array<string, string> Array of provider keys and labels.
     */
    private static function get_providers(): array
    {
        return ProviderFactory::get_provider_options();
    }

    /**
     * Display debug notice if set.
     */
    public static function display_debug_notice(): void
    {
        $screen = get_current_screen();
        if ($screen && in_array($screen->id, ['shop_order', 'woocommerce_page_wc-orders'])) {
            global $post;
            $order_id = 0;
            if ($post) {
                $order_id = $post->ID;
            } elseif (isset($_GET['id'])) {
                $order_id = absint($_GET['id']);
            }

            if ($order_id) {
                $msg = get_transient('wc_cargo_tracker_debug_notice_' . $order_id);
                if ($msg) {
                    echo '<div class="notice notice-success is-dismissible"><p>' . esc_html($msg) . '</p></div>';
                    delete_transient('wc_cargo_tracker_debug_notice_' . $order_id);
                }
            }
        }
    }
}
