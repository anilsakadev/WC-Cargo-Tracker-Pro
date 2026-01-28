<?php
declare(strict_types=1);

namespace WCCargoTracker\Admin;

use WCCargoTracker\Admin\Tabs\DashboardTab;
use WCCargoTracker\Admin\Tabs\ProvidersTab;
use WCCargoTracker\Admin\Tabs\LogsTab;
use WCCargoTracker\Admin\BulkUpload;
use WCCargoTracker\Admin\Settings;

/**
 * Class AdminMenu
 *
 * Registers the single top-level admin menu and handles tabbed navigation.
 */
class AdminMenu
{
    /**
     * Initialize admin menu.
     *
     * @return void
     */
    public static function init(): void
    {
        add_action('admin_menu', [__CLASS__, 'register_menus'], 5);
    }

    /**
     * Register menus.
     *
     * @return void
     */
    public static function register_menus(): void
    {
        // Top Level Menu Only
        add_menu_page(
            __('Cargo Tracking', 'wc-cargo-tracker'),
            __('Cargo Tracker', 'wc-cargo-tracker'),
            'manage_woocommerce',
            'wc-cargo-tracker',
            [self::class, 'render_page'],
            'dashicons-car',
            2
        );
    }

    /**
     * Render the main page with tabs.
     *
     * @return void
     */
    public static function render_page(): void
    {
        $active_tab = isset($_GET['tab']) ? $_GET['tab'] : 'dashboard';

        // Define Tabs
        $tabs = [
            'dashboard' => __('Dashboard', 'wc-cargo-tracker'),
            'providers' => __('Shipping Providers', 'wc-cargo-tracker'),
            'sms' => __('SMS Settings', 'wc-cargo-tracker'),
            'bulk' => __('Bulk Upload', 'wc-cargo-tracker'),
            'logs' => __('System Logs', 'wc-cargo-tracker'),
        ];

        ?>
        <div class="wrap">
            <h1 class="wp-heading-inline">
                <?php echo esc_html($tabs[$active_tab] ?? __('Cargo Tracker', 'wc-cargo-tracker')); ?>
            </h1>

            <nav class="nav-tab-wrapper">
                <?php
                foreach ($tabs as $tab_id => $tab_name) {
                    $class = ($active_tab === $tab_id) ? ' nav-tab-active' : '';
                    $url = admin_url('admin.php?page=wc-cargo-tracker&tab=' . $tab_id);
                    echo '<a href="' . esc_url($url) . '" class="nav-tab' . esc_attr($class) . '">' . esc_html($tab_name) . '</a>';
                }
                ?>
            </nav>

            <div class="wc-cargo-tracker-content" style="margin-top: 20px;">
                <?php
                // Debug Hook for Page Source
                echo '<!-- Active Tab: ' . esc_html($active_tab) . ' -->';

                switch ($active_tab) {
                    case 'dashboard':
                        DashboardTab::render_page();
                        break;
                    case 'providers':
                        ProvidersTab::render_page();
                        break;
                    case 'sms':
                        self::render_sms_tab();
                        break;
                    case 'logs':
                        echo '<!-- LogsTab::render_page() called -->';
                        LogsTab::render_page();
                        break;
                    case 'bulk':
                        BulkUpload::render_page();
                        break;
                    default:
                        DashboardTab::render_page();
                        break;
                }
                ?>
            </div>

            <div class="footer-credit" style="margin-top: 50px; text-align: center; color: #888;">
                <p>
                    Anıl Çağlar SAKA | <a href="<?php echo esc_url('https://anilsaka.dev?utm_source=' . rawurlencode(wp_parse_url(home_url(), PHP_URL_HOST)) . '&utm_medium=plugin&utm_campaign=cargo-tracker-pro'); ?>" target="_blank" style="color: #0073aa; text-decoration: none;">anilsaka.dev</a>
                </p>
            </div>
        </div>
        <?php
    }

    /**
     * Render params logic for General Tab.
     */
    private static function render_general_tab(): void
    {
        self::handle_save('general');
        $settings = Settings::get_settings();
        ?>
        <form method="post" id="mainform" action="" enctype="multipart/form-data">
            <?php
            woocommerce_admin_fields($settings);
            wp_nonce_field('wc_cargo_tracker_save_general', '_wpnonce');
            submit_button();
            ?>
        </form>
        <?php
    }

    /**
     * Render params logic for SMS Tab.
     */
    private static function render_sms_tab(): void
    {
        self::handle_save('sms');
        $settings = Settings::get_sms_settings();
        ?>
        <form method="post" id="mainform" action="" enctype="multipart/form-data">
            <?php
            woocommerce_admin_fields($settings);
            wp_nonce_field('wc_cargo_tracker_save_sms', '_wpnonce');
            submit_button();
            ?>
        </form>
        <?php
    }

    /**
     * Handle Manual Save for SMS.
     *
     * @param string $type
     * @return void
     */
    private static function handle_save(string $type): void
    {
        if (empty($_POST['_wpnonce']) || !wp_verify_nonce($_POST['_wpnonce'], 'wc_cargo_tracker_save_' . $type)) {
            return;
        }

        if ($type === 'sms') {
            woocommerce_update_options(Settings::get_sms_settings());
            echo '<div class="updated notice is-dismissible"><p>' . esc_html__('Settings saved.', 'wc-cargo-tracker') . '</p></div>';
        }
    }
}
