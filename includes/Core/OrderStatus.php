<?php
declare(strict_types=1);

namespace WCCargoTracker\Core;

/**
 * Class OrderStatus
 *
 * Registers custom order statuses.
 */
class OrderStatus
{
    /**
     * Initialize the class.
     *
     * @return void
     */
    public static function init(): void
    {
        add_action('init', [__CLASS__, 'register_shipped_status']);
        add_filter('wc_order_statuses', [__CLASS__, 'add_shipped_status_to_list']);
        add_filter('woocommerce_email_actions', [__CLASS__, 'add_shipped_email_action']);
    }

    /**
     * Register 'Shipped' post status.
     *
     * @return void
     */
    public static function register_shipped_status(): void
    {
        register_post_status('wc-shipped', [
            'label' => _x('Shipped', 'Order status', 'wc-cargo-tracker'),
            'public' => true,
            'exclude_from_search' => false,
            'show_in_admin_all_list' => true,
            'show_in_admin_status_list' => true,
            'label_count' => _n_noop('Shipped <span class="count">(%s)</span>', 'Shipped <span class="count">(%s)</span>', 'wc-cargo-tracker')
        ]);
    }

    /**
     * Add 'Shipped' to WC order statuses list.
     *
     * @param array $order_statuses Existing statuses.
     * @return array Modified statuses.
     */
    public static function add_shipped_status_to_list(array $order_statuses): array
    {
        $new_order_statuses = [];

        // Insert after 'processing'
        foreach ($order_statuses as $key => $status) {
            $new_order_statuses[$key] = $status;

            if ('wc-processing' === $key) {
                $new_order_statuses['wc-shipped'] = _x('Shipped', 'Order status', 'wc-cargo-tracker');
            }
        }

        return $new_order_statuses;
    }

    /**
     * Allow emails to be triggered for this custom status.
     * 
     * @param array $actions
     * @return array
     */
    public static function add_shipped_email_action(array $actions): array
    {
        // Add custom action that can be hooked into if needed, 
        // or ensure standard emails might trigger if configured.
        $actions[] = 'woocommerce_order_status_wc-shipped';
        return $actions;
    }
}
