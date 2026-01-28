<?php
/**
 * Fired when the plugin is uninstalled.
 */

if (!defined('WP_UNINSTALL_PLUGIN')) {
    exit;
}

// Clean up options
delete_option('wc_cargo_tracker_custom_providers');
delete_option('wc_cargo_tracker_sms_enabled');
delete_option('wc_cargo_tracker_sms_provider');
delete_option('wc_cargo_tracker_sms_username');
delete_option('wc_cargo_tracker_sms_password');
delete_option('wc_cargo_tracker_sms_sender_id');
delete_option('wc_cargo_tracker_sms_template');

// Optional: Clean up order meta if strict cleanup is desired?
// Usually keeping order history (tracking numbers) is preferred even if plugin is uninstalled,
// unless user explicitly wants to "purge". For a standard uninstall, options cleanup is sufficient safety.
