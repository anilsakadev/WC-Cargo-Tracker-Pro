<?php
declare(strict_types=1);

namespace WCCargoTracker\Admin;

/**
 * Class DashboardWidget
 *
 * Displays cargo tracking statistics on the WordPress dashboard.
 */
class DashboardWidget
{
    /**
     * Initialize the dashboard widget.
     *
     * @return void
     */
    public static function init(): void
    {
        add_action('wp_dashboard_setup', [__CLASS__, 'add_dashboard_widget']);
    }

    /**
     * Register the dashboard widget.
     *
     * @return void
     */
    public static function add_dashboard_widget(): void
    {
        // Only if WooCommerce is active
        if (!class_exists('WooCommerce')) {
            return;
        }

        wp_add_dashboard_widget(
            'wc_cargo_tracker_dashboard_widget',
            __('Cargo Tracking Status', 'wc-cargo-tracker'),
            [__CLASS__, 'render_widget']
        );
    }

    /**
     * Render the widget content.
     *
     * @return void
     */
    public static function render_widget(): void
    {
        $shipped_count = self::get_order_count_with_tracking(['processing', 'shipped']); // 'wc-shipped' is passed as 'shipped' usually in wc_get_orders or needs 'wc-' prefix?
        // wc_get_orders 'status' arg usually accepts wihtout 'wc-' prefix if standard, but custom ones might need check.
        // WC standardizes to 'wc-' prefix internally but accepts without.
        // Let's use 'processing' and 'shipped'.

        $completed_count = self::get_order_count_with_tracking(['completed']);

        ?>
        <div class="wc-cargo-tracker-stats" style="display: flex; gap: 20px; text-align: center;">
            <div class="card"
                style="flex: 1; padding: 20px; background: #fff; border-left: 4px solid #7f54b3; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
                <h3 style="margin-top: 0; font-size: 14px; color: #666;">
                    <?php esc_html_e('Orders In Transit', 'wc-cargo-tracker'); ?>
                </h3>
                <p style="font-size: 24px; font-weight: bold; margin: 10px 0 0; color: #333;">
                    <?php echo esc_html((string) $shipped_count); ?>
                </p>
            </div>
            <div class="card"
                style="flex: 1; padding: 20px; background: #fff; border-left: 4px solid #46b450; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
                <h3 style="margin-top: 0; font-size: 14px; color: #666;">
                    <?php esc_html_e('Completed Deliveries', 'wc-cargo-tracker'); ?>
                </h3>
                <p style="font-size: 24px; font-weight: bold; margin: 10px 0 0; color: #333;">
                    <?php echo esc_html((string) $completed_count); ?>
                </p>
            </div>
        </div>
        <?php
    }

    /**
     * Get count of orders with tracking number for specific statuses.
     *
     * @param array $statuses Order statuses to check.
     * @return int Count of orders.
     */
    private static function get_order_count_with_tracking(array $statuses): int
    {
        $args = [
            'status' => $statuses,
            'limit' => -1,
            'return' => 'ids',
            'meta_query' => [
                [
                    'key' => '_tracking_number',
                    'value' => '',
                    'compare' => '!='
                ]
            ]
        ];

        $orders = wc_get_orders($args);

        return count($orders);
    }
}
