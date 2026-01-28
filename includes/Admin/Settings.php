<?php
declare(strict_types=1);

namespace WCCargoTracker\Admin;

/**
 * Class Settings
 *
 * Provides settings definitions for the admin menu.
 */
class Settings
{
    /**
     * Initialize settings (deprecated hook removal).
     * Keeping init for backwards compatibility or if we need to register other things later.
     * Currently AdminMenu handles the page registration.
     */
    public static function init(): void
    {
        // No longer hooking into wc_settings_tabs_array
    }

    /**
     * Get all the settings for this plugin for @see woocommerce_admin_fields() function.
     *
     * @return array Array of settings for the WooCommerce API.
     */
    public static function get_settings(): array
    {
        $settings = [
            'section_title' => [
                'name' => __('Cargo Tracking Settings', 'wc-cargo-tracker'),
                'type' => 'title',
                'desc' => __('Shipping providers are automatically listed from the plugin library.', 'wc-cargo-tracker'),
                'id' => 'wc_cargo_tracker_section_title'
            ],

            'section_end' => [
                'type' => 'sectionend',
                'id' => 'wc_cargo_tracker_section_end'
            ]
        ];

        return apply_filters('wc_cargo_tracker_settings', $settings);
    }

    /**
     * Get SMS settings.
     *
     * @return array
     */
    public static function get_sms_settings(): array
    {
        $settings = [
            'sms_section_title' => [
                'name' => __('SMS Integration Settings', 'wc-cargo-tracker'),
                'type' => 'title',
                'desc' => __('Manage your SMS provider credentials and message templates here.', 'wc-cargo-tracker'),
                'id' => 'wc_cargo_tracker_sms_options',
            ],
            [
                'title' => __('Notification Language', 'wc-cargo-tracker'),
                'desc' => __('Select default language for email and SMS notifications. Order WPML/Polylang language takes priority if available.', 'wc-cargo-tracker'),
                'id' => 'wc_cargo_tracker_language',
                'type' => 'select',
                'default' => 'en_US',
                'options' => [
                    'en_US' => 'English',
                    'tr_TR' => 'Türkçe',
                    'de_DE' => 'Deutsch',
                    'es_ES' => 'Español',
                    'pl_PL' => 'Polski',
                    'ru_RU' => 'Русский'
                ],
                'desc_tip' => true,
            ],
            [
                'title' => __('Enable SMS Service', 'wc-cargo-tracker'),
                'desc' => __('Send SMS when order status changes to "Shipped".', 'wc-cargo-tracker'),
                'id' => 'wc_cargo_tracker_sms_enabled',
                'type' => 'checkbox',
            ],
            [
                'title' => __('Enable Test Mode', 'wc-cargo-tracker'),
                'desc' => __('Log to "System Logs" tab instead of sending real SMS. No credits used.', 'wc-cargo-tracker'),
                'id' => 'wc_cargo_tracker_sms_test_mode',
                'type' => 'checkbox',
            ],
            [
                'title' => __('Email Preview', 'wc-cargo-tracker'),
                'desc' => '<a href="' . admin_url('admin-post.php?action=wc_cargo_tracker_preview_email') . '" target="_blank" class="button">' . __('Preview Shipping Email Template', 'wc-cargo-tracker') . '</a>',
                'type' => 'title',
                'id' => 'wc_cargo_tracker_email_preview_btn'
            ],
            [
                'title' => __('SMS Provider', 'wc-cargo-tracker'),
                'id' => 'wc_cargo_tracker_sms_provider',
                'type' => 'select',
                'options' => [
                    'netgsm' => 'NetGSM',
                    'twilio' => 'Twilio',
                    'verimor' => 'Verimor',
                ],
            ],
            [
                'title' => __('Username / API Key', 'wc-cargo-tracker'),
                'id' => 'wc_cargo_tracker_sms_username',
                'type' => 'text',
            ],
            [
                'title' => __('Password / Secret Key', 'wc-cargo-tracker'),
                'id' => 'wc_cargo_tracker_sms_password',
                'type' => 'password',
            ],
            [
                'title' => __('Sender ID', 'wc-cargo-tracker'),
                'id' => 'wc_cargo_tracker_sms_sender_id',
                'type' => 'text',
            ],
            [
                'title' => __('SMS Template (Default - English)', 'wc-cargo-tracker'),
                'id' => 'wc_cargo_tracker_sms_template',
                'type' => 'textarea',
                'description' => __('Available variables: {customer_name}, {tracking_number}, {tracking_url}, {order_id}', 'wc-cargo-tracker'),
                'default' => 'Dear {customer_name}, your order #{order_id} has been shipped. Tracking: {tracking_number}',
                'desc_tip' => true,
            ],
            [
                'title' => __('SMS Template (Turkish)', 'wc-cargo-tracker'),
                'id' => 'wc_cargo_tracker_sms_template_tr_TR',
                'type' => 'textarea',
                'default' => 'Sayın {customer_name}, #{order_id} nolu siparişiniz kargoya verildi. Takip No: {tracking_number}',
            ],
            [
                'title' => __('SMS Template (German)', 'wc-cargo-tracker'),
                'id' => 'wc_cargo_tracker_sms_template_de_DE',
                'type' => 'textarea',
                'default' => 'Hallo {customer_name}, Ihre Bestellung #{order_id} wurde versandt. Sendungsnummer: {tracking_number}',
            ],
            [
                'title' => __('SMS Template (Spanish)', 'wc-cargo-tracker'),
                'id' => 'wc_cargo_tracker_sms_template_es_ES',
                'type' => 'textarea',
                'default' => 'Hola {customer_name}, su pedido #{order_id} ha sido enviado. Número de seguimiento: {tracking_number}',
            ],
            [
                'title' => __('SMS Template (Polish)', 'wc-cargo-tracker'),
                'id' => 'wc_cargo_tracker_sms_template_pl_PL',
                'type' => 'textarea',
                'default' => 'Witaj {customer_name}, Twoje zamówienie #{order_id} zostało wysłane. Numer śledzenia: {tracking_number}',
            ],
            [
                'title' => __('SMS Template (Russian)', 'wc-cargo-tracker'),
                'id' => 'wc_cargo_tracker_sms_template_ru_RU',
                'type' => 'textarea',
                'default' => 'Здравствуйте {customer_name}, ваш заказ #{order_id} отправлен. Номер отслеживания: {tracking_number}',
            ],
            [
                'type' => 'sectionend',
                'id' => 'wc_cargo_tracker_sms_options',
            ]
        ];

        return apply_filters('wc_cargo_tracker_sms_settings', $settings);
    }
}
