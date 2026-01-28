<?php
declare(strict_types=1);

namespace WCCargoTracker\Admin\Tabs;

use WCCargoTracker\ProviderFactory;

/**
 * Class DashboardTab
 *
 * Displays general statistics and summary for the plugin.
 */
class DashboardTab
{
    /**
     * Render the dashboard page.
     *
     * @return void
     */
    public static function render_page(): void
    {
        $shipped_count = self::get_shipped_order_count();
        $provider_count = count(ProviderFactory::get_provider_options());

        $sms_enabled = get_option('wc_cargo_tracker_sms_enabled') === 'yes';
        $sms_status_color = $sms_enabled ? '#10b981' : '#f59e0b'; // Emerald-500 : Amber-500
        $sms_status_text = $sms_enabled ? esc_html__('Active', 'wc-cargo-tracker') : esc_html__('Disabled', 'wc-cargo-tracker');
        $sms_border_color = $sms_enabled ? '#10b981' : '#f59e0b';

        ?>
        <div class="wrap"
            style="font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;">

            <div class="welcome-panel"
                style="margin-top:20px; border: 1px solid #e0e0e0; padding: 24px; background: #fff; box-shadow: 0 1px 2px rgba(0,0,0,0.05); border-radius: 6px;">
                <h2 style="margin: 0; font-size: 20px; font-weight: 600; color: #111827;">
                    <?php esc_html_e('Cargo Tracker Pro', 'wc-cargo-tracker'); ?>
                </h2>
                <p style="margin-top: 8px; font-size: 14px; color: #6b7280;">
                    <?php esc_html_e('Manage your orders and shipping processes at a glance.', 'wc-cargo-tracker'); ?>
                </p>
            </div>

            <div style="display: flex; gap: 24px; margin-top: 24px; flex-wrap: wrap;">

                <!-- Widget 1: Shipped Orders -->
                <div
                    style="flex: 1; min-width: 240px; background: #fff; border: 1px solid #e0e0e0; border-radius: 6px; border-left: 4px solid #3b82f6; padding: 24px; box-shadow: 0 1px 2px rgba(0,0,0,0.05);">
                    <h3
                        style="margin: 0; font-size: 13px; font-weight: 500; text-transform: uppercase; letter-spacing: 0.5px; color: #6b7280;">
                        <?php esc_html_e('Total Shipped', 'wc-cargo-tracker'); ?>
                    </h3>
                    <div style="margin-top: 12px; font-size: 36px; font-weight: 700; color: #111827; line-height: 1;">
                        <?php echo esc_html((string) $shipped_count); ?>
                    </div>
                </div>

                <!-- Widget 2: Active Providers -->
                <div
                    style="flex: 1; min-width: 240px; background: #fff; border: 1px solid #e0e0e0; border-radius: 6px; border-left: 4px solid #10b981; padding: 24px; box-shadow: 0 1px 2px rgba(0,0,0,0.05);">
                    <h3
                        style="margin: 0; font-size: 13px; font-weight: 500; text-transform: uppercase; letter-spacing: 0.5px; color: #6b7280;">
                        <?php esc_html_e('Active Providers', 'wc-cargo-tracker'); ?>
                    </h3>
                    <div style="margin-top: 12px; font-size: 36px; font-weight: 700; color: #111827; line-height: 1;">
                        <?php echo esc_html((string) $provider_count); ?>
                    </div>
                </div>

                <!-- Widget 3: SMS Status -->
                <div
                    style="flex: 1; min-width: 240px; background: #fff; border: 1px solid #e0e0e0; border-radius: 6px; border-left: 4px solid <?php echo esc_attr($sms_border_color); ?>; padding: 24px; box-shadow: 0 1px 2px rgba(0,0,0,0.05);">
                    <h3
                        style="margin: 0; font-size: 13px; font-weight: 500; text-transform: uppercase; letter-spacing: 0.5px; color: #6b7280;">
                        <?php esc_html_e('SMS Status', 'wc-cargo-tracker'); ?>
                    </h3>
                    <div
                        style="margin-top: 12px; font-size: 24px; font-weight: 700; color: <?php echo esc_attr($sms_border_color); ?>; line-height: 1.5;">
                        <?php echo $sms_status_text; ?>
                    </div>
                </div>

            </div>

            <!-- Recent Orders Table -->
            <div
                style="margin-top: 32px; background: #fff; border: 1px solid #e0e0e0; border-radius: 6px; box-shadow: 0 1px 2px rgba(0,0,0,0.05); overflow: hidden;">
                <div style="padding: 16px 24px; border-bottom: 1px solid #e0e0e0; background: #f9fafb;">
                    <h3 style="margin: 0; font-size: 16px; font-weight: 600; color: #111827;">
                        <?php esc_html_e('Recent Activity', 'wc-cargo-tracker'); ?>
                    </h3>
                </div>

                <table class="wp-list-table widefat fixed striped" style="border: none; box-shadow: none;">
                    <thead>
                        <tr style="background: #fff;">
                            <th style="padding: 12px 24px; font-weight: 600; color: #374151; border-bottom: 1px solid #e5e7eb;">
                                <?php esc_html_e('Order', 'wc-cargo-tracker'); ?></th>
                            <th style="padding: 12px 24px; font-weight: 600; color: #374151; border-bottom: 1px solid #e5e7eb;">
                                <?php esc_html_e('Customer', 'wc-cargo-tracker'); ?></th>
                            <th style="padding: 12px 24px; font-weight: 600; color: #374151; border-bottom: 1px solid #e5e7eb;">
                                <?php esc_html_e('Provider', 'wc-cargo-tracker'); ?></th>
                            <th style="padding: 12px 24px; font-weight: 600; color: #374151; border-bottom: 1px solid #e5e7eb;">
                                <?php esc_html_e('Tracking No', 'wc-cargo-tracker'); ?></th>
                            <th style="padding: 12px 24px; font-weight: 600; color: #374151; border-bottom: 1px solid #e5e7eb;">
                                <?php esc_html_e('Date', 'wc-cargo-tracker'); ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $recent_orders = self::get_recent_shipped_orders();
                        if (empty($recent_orders)) {
                            echo '<tr><td colspan="5" style="padding: 24px; text-align: center; color: #6b7280;">' . esc_html__('No shipped orders yet.', 'wc-cargo-tracker') . '</td></tr>';
                        } else {
                            foreach ($recent_orders as $order_data) {
                                echo '<tr style="border-bottom: 1px solid #f3f4f6;">';
                                echo '<td style="padding: 12px 24px;"><a href="' . esc_url(get_edit_post_link($order_data['id'])) . '" style="font-weight: 600; color: #3b82f6; text-decoration: none;">#' . esc_html((string) $order_data['id']) . '</a></td>';
                                echo '<td style="padding: 12px 24px; color: #111827;">' . esc_html($order_data['customer']) . '</td>';
                                echo '<td style="padding: 12px 24px; color: #4b5563;">' . esc_html($order_data['provider']) . '</td>';
                                echo '<td style="padding: 12px 24px;"><code style="background: #f3f4f6; color: #374151; padding: 2px 6px; border-radius: 4px; font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace; font-size: 12px;">' . esc_html($order_data['tracking']) . '</code></td>';
                                echo '<td style="padding: 12px 24px; color: #6b7280;">' . esc_html($order_data['date']) . '</td>';
                                echo '</tr>';
                            }
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php
    }

    /**
     * Get count of shipped orders.
     *
     * @return int
     */
    private static function get_shipped_order_count(): int
    {
        $query = new \WC_Order_Query([
            'status' => 'wc-shipped',
            'limit' => 1,
            'return' => 'ids',
            'paginate' => true
        ]);
        $results = $query->get_orders();
        return (int) $results->total;
    }

    /**
     * Get recent shipped orders.
     *
     * @return array
     */
    private static function get_recent_shipped_orders(): array
    {
        $query = new \WC_Order_Query([
            'status' => 'wc-shipped',
            'limit' => 5,
            'orderby' => 'date',
            'order' => 'DESC',
        ]);

        $orders = $query->get_orders();
        $data = [];

        foreach ($orders as $order) {
            $provider_key = $order->get_meta('_cargo_provider');
            $provider_label = $provider_key;
            $provider = ProviderFactory::get_provider($provider_key);
            if ($provider) {
                $provider_label = $provider->get_label();
            }

            $data[] = [
                'id' => $order->get_id(),
                'customer' => $order->get_formatted_billing_full_name(),
                'provider' => $provider_label,
                'tracking' => $order->get_meta('_tracking_number'),
                'date' => $order->get_date_created()->date_i18n(get_option('date_format')),
            ];
        }

        return $data;
    }
}
