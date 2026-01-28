<?php
/**
 * Plugin Name:       WC Cargo Tracker Pro
 * Plugin URI:        https://anilsaka.dev
 * Description:       Advanced cargo tracking integration for WooCommerce with SMS notifications.
 * Version:           1.0.0
 * Author:            Anıl Çağlar SAKA
 * Author URI:        https://anilsaka.dev
 * Text Domain:       wc-cargo-tracker
 * Domain Path:       /languages
 * License:           GPLv2 or later
 * Requires at least: 6.0
 * Requires PHP:      8.1
 * WC requires at least: 8.0
 * WC tested up to: 9.0
 */

declare(strict_types=1);

use WCCargoTracker\Autoloader;

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}

// Define Constants
define('WCCARGO_VERSION', '1.0.0');
define('WCCARGO_PATH', plugin_dir_path(__FILE__));
define('WCCARGO_URL', plugin_dir_url(__FILE__));

// Initial Setup
require_once WCCARGO_PATH . 'includes/Autoloader.php';
Autoloader::register();

/**
 * Declare HPOS compatibility.
 */
add_action('before_woocommerce_init', function () {
    if (class_exists(\Automattic\WooCommerce\Utilities\FeaturesUtil::class)) {
        \Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility('custom_order_tables', __FILE__, true);
    }
});

/**
 * Initialize the plugin.
 */
function wc_cargo_tracker_init(): void
{
    // Check if WooCommerce is active
    if (!class_exists('WooCommerce')) {
        add_action('admin_notices', 'wc_cargo_tracker_wc_missing_notice');
        return;
    }

    // Initialize Security (must be early)
    \WCCargoTracker\Security\CredentialsManager::init();

    // Initialize Log Manager
    \WCCargoTracker\Admin\LogManager::init();

    // Initialize Admin Classes
    if (is_admin()) {
        // Direct Menu Registration for Reliability (Priority 1)
        add_action('admin_menu', [\WCCargoTracker\Admin\AdminMenu::class, 'register_menus'], 1);

        \WCCargoTracker\Admin\Settings::init();
        \WCCargoTracker\Admin\OrderMetaBox::init();
        \WCCargoTracker\Admin\DashboardWidget::init();
        \WCCargoTracker\Admin\EmailPreview::init();
        \WCCargoTracker\Admin\BulkUpload::init();
    }

    // Initialize Core Features
    \WCCargoTracker\Core\OrderStatus::init();
    \WCCargoTracker\SMS\SMSManager::init();

    // Initialize Frontend Display
    if (!is_admin() || (defined('DOING_AJAX') && DOING_AJAX)) {
        \WCCargoTracker\Frontend\OrderDisplay::init();
    }

    // Initialize Email Integration
    \WCCargoTracker\Emails\EmailIntegrator::init();

    // Load Text Domain
    load_plugin_textdomain('wc-cargo-tracker', false, dirname(plugin_basename(__FILE__)) . '/languages');
}
add_action('plugins_loaded', 'wc_cargo_tracker_init');

/**
 * Admin notice for missing WooCommerce dependency.
 */
function wc_cargo_tracker_wc_missing_notice(): void
{
    ?>
    <div class="notice notice-error is-dismissible">
        <p>
            <?php esc_html_e('Cargo Tracker Pro requires WooCommerce to be installed and active.', 'wc-cargo-tracker'); ?>
        </p>
    </div>
    <?php
}
