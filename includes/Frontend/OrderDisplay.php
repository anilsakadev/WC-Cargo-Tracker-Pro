<?php
declare(strict_types=1);

namespace WCCargoTracker\Frontend;

use WCCargoTracker\Providers\ProviderInterface;
use WCCargoTracker\ProviderFactory;

/**
 * Class OrderDisplay
 *
 * Handles frontend display of tracking information.
 */
class OrderDisplay
{

    /**
     * Initialize frontend hooks.
     *
     * @return void
     */
    public static function init(): void
    {
        add_filter('woocommerce_my_account_my_orders_actions', [__CLASS__, 'add_my_account_action'], 10, 2);
        add_action('woocommerce_order_details_after_order_table', [__CLASS__, 'show_tracking_in_detail']);
        add_action('wp_enqueue_scripts', [__CLASS__, 'enqueue_assets']);
    }

    /**
     * Enqueue frontend assets.
     *
     * @return void
     */
    public static function enqueue_assets(): void
    {
        if (is_account_page() || is_wc_endpoint_url('order-received')) {
            wp_enqueue_style(
                'wc-cargo-tracker-style',
                WCCARGO_URL . 'assets/css/wc-cargo-tracker.css',
                [],
                WCCARGO_VERSION
            );
        }
    }

    /**
     * Add "Track Cargo" button to My Account orders list.
     *
     * @param array $actions Current actions.
     * @param \WC_Order $order Order object.
     * @return array Modified actions.
     */
    public static function add_my_account_action(array $actions, \WC_Order $order): array
    {
        $tracking_url = self::get_tracking_url($order);

        if ($tracking_url) {
            $button_text = apply_filters('wc_cargo_tracker_my_account_button_text', __('Track My Package', 'wc-cargo-tracker'));

            $actions['track-cargo'] = [
                'url' => $tracking_url,
                'name' => $button_text,
            ];
        }

        return $actions;
    }

    /**
     * Show tracking info in Order Details.
     *
     * @param \WC_Order $order Order object.
     * @return void
     */
    public static function show_tracking_in_detail(\WC_Order $order): void
    {
        $tracking_url = self::get_tracking_url($order);
        $provider_label = self::get_provider_label($order);
        $tracking_number = $order->get_meta('_tracking_number');

        if ($tracking_url && $tracking_number) {
            $title_text = apply_filters('wc_cargo_tracker_detail_title', __('Shipping Tracking Information', 'wc-cargo-tracker'));
            $button_text = apply_filters('wc_cargo_tracker_detail_button_text', __('Track My Package', 'wc-cargo-tracker'));

            ?>
            <div class="wc-cargo-tracking-info">
                <h2><?php echo esc_html($title_text); ?></h2>
                <p>
                    <strong><?php esc_html_e('Carrier:', 'wc-cargo-tracker'); ?></strong>
                    <?php echo esc_html($provider_label); ?><br>
                    <strong><?php esc_html_e('Tracking Number:', 'wc-cargo-tracker'); ?></strong>
                    <?php echo esc_html($tracking_number); ?>
                </p>
                <p>
                    <a href="<?php echo esc_url($tracking_url); ?>" target="_blank"
                        class="button button-primary alt wc-cargo-tracking-button">
                        <?php echo esc_html($button_text); ?>
                    </a>
                </p>
            </div>
            <?php
        }
    }

    /**
     * Helper to get tracking URL.
     *
     * @param \WC_Order $order
     * @return string|null
     */
    private static function get_tracking_url(\WC_Order $order): ?string
    {
        $provider_key = $order->get_meta('_cargo_provider');
        $tracking_number = $order->get_meta('_tracking_number');

        if (!$provider_key || !$tracking_number) {
            return null;
        }

        $provider = ProviderFactory::get_provider($provider_key);
        if ($provider) {
            return $provider->get_tracking_url($tracking_number);
        }

        return null;
    }

    /**
     * Helper to get provider label.
     *
     * @param \WC_Order $order
     * @return string
     */
    private static function get_provider_label(\WC_Order $order): string
    {
        $provider_key = $order->get_meta('_cargo_provider');

        $provider = ProviderFactory::get_provider($provider_key);
        if ($provider) {
            return $provider->get_label();
        }

        return $provider_key;
    }
}
