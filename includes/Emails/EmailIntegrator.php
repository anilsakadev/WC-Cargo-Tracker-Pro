<?php
declare(strict_types=1);

namespace WCCargoTracker\Emails;

use WCCargoTracker\Providers\ProviderInterface;
use WCCargoTracker\ProviderFactory;

/**
 * Class EmailIntegrator
 *
 * Adds tracking information to WooCommerce emails.
 */
class EmailIntegrator
{
    /**
     * Multilingual strings for email content.
     */
    private static array $strings = [
        'en_US' => [
            'title' => 'Shipping Tracking Information',
            'button' => 'Track My Package',
            'provider' => 'Carrier:',
            'tracking_number' => 'Tracking Number:',
            'tracking_link' => 'Tracking Link:',
        ],
        'tr_TR' => [
            'title' => 'Kargo Takip Bilgileri',
            'button' => 'Kargom Nerede?',
            'provider' => 'Kargo Firması:',
            'tracking_number' => 'Takip Numarası:',
            'tracking_link' => 'Takip Linki:',
        ],
        'de_DE' => [
            'title' => 'Sendungsverfolgung',
            'button' => 'Sendung verfolgen',
            'provider' => 'Versanddienstleister:',
            'tracking_number' => 'Sendungsnummer:',
            'tracking_link' => 'Tracking-Link:',
        ],
        'es_ES' => [
            'title' => 'Información de Seguimiento',
            'button' => '¿Dónde está mi paquete?',
            'provider' => 'Transportista:',
            'tracking_number' => 'Número de seguimiento:',
            'tracking_link' => 'Enlace de seguimiento:',
        ],
        'pl_PL' => [
            'title' => 'Informacje o śledzeniu przesyłki',
            'button' => 'Śledź paczkę',
            'provider' => 'Przewoźnik:',
            'tracking_number' => 'Numer śledzenia:',
            'tracking_link' => 'Link do śledzenia:',
        ],
        'ru_RU' => [
            'title' => 'Информация об отслеживании',
            'button' => 'Отследить посылку',
            'provider' => 'Перевозчик:',
            'tracking_number' => 'Номер отслеживания:',
            'tracking_link' => 'Ссылка для отслеживания:',
        ],
    ];

    /**
     * Initialize email hooks.
     *
     * @return void
     */
    public static function init(): void
    {
        add_action('woocommerce_email_order_meta', [__CLASS__, 'add_email_tracking_info'], 20, 4);
    }

    /**
     * Get the order locale.
     *
     * @param \WC_Order $order Order object.
     * @return string Locale code.
     */
    private static function get_order_locale(\WC_Order $order): string
    {
        // 1. Check WPML language
        $locale = $order->get_meta('_wpml_language');
        if ($locale) {
            // WPML stores just 'en', 'tr', etc. - convert to full locale
            $locale_map = ['en' => 'en_US', 'tr' => 'tr_TR', 'de' => 'de_DE', 'es' => 'es_ES', 'pl' => 'pl_PL', 'ru' => 'ru_RU'];
            return $locale_map[$locale] ?? 'en_US';
        }

        // 2. Check order locale meta
        $locale = $order->get_meta('_locale');
        if ($locale && isset(self::$strings[$locale])) {
            return $locale;
        }

        // 3. Check plugin language setting
        $plugin_lang = get_option('wc_cargo_tracker_language', 'en_US');
        if (isset(self::$strings[$plugin_lang])) {
            return $plugin_lang;
        }

        return 'en_US';
    }

    /**
     * Get translated string for order locale.
     *
     * @param string $key String key.
     * @param \WC_Order $order Order object.
     * @return string Translated string.
     */
    private static function get_string(string $key, \WC_Order $order): string
    {
        $locale = self::get_order_locale($order);
        return self::$strings[$locale][$key] ?? self::$strings['en_US'][$key] ?? '';
    }

    /**
     * Add tracking info to emails.
     *
     * @param \WC_Order $order Order object.
     * @param bool $sent_to_admin Whether email is sent to admin.
     * @param bool $plain_text Whether email is plain text.
     * @param \WC_Email $email Email object.
     * @return void
     */
    public static function add_email_tracking_info($order, $sent_to_admin, $plain_text, $email = null): void
    {
        $tracking_url = self::get_tracking_url($order);
        $provider_label = self::get_provider_label($order);
        $tracking_number = $order->get_meta('_tracking_number');

        if ($tracking_url && $tracking_number) {
            // Get translated strings with filter support
            // Sanitize filter output to prevent injection from third-party code
            $title_text = sanitize_text_field(
                apply_filters('wc_cargo_tracker_email_title', self::get_string('title', $order), $order)
            );
            $button_text = sanitize_text_field(
                apply_filters('wc_cargo_tracker_email_button_text', self::get_string('button', $order), $order)
            );
            $provider_text = self::get_string('provider', $order);
            $tracking_number_text = self::get_string('tracking_number', $order);
            $tracking_link_text = self::get_string('tracking_link', $order);

            // Sanitize dynamic data
            $safe_provider_label = sanitize_text_field($provider_label);
            $safe_tracking_number = sanitize_text_field($tracking_number);
            $safe_tracking_url = esc_url($tracking_url);

            if ($plain_text) {
                // Plain text email - still sanitize for control characters
                echo "\n" . $title_text . "\n";
                echo "---------------------------------\n";
                echo $provider_text . ' ' . $safe_provider_label . "\n";
                echo $tracking_number_text . ' ' . $safe_tracking_number . "\n";
                echo $tracking_link_text . ' ' . $safe_tracking_url . "\n\n";
            } else {
                ?>
                <div
                    style="margin-top: 20px; margin-bottom: 20px; padding: 15px; border: 1px solid #e5e5e5; background-color: #f9f9f9;">
                    <h2 style="font-size: 18px; margin-bottom: 10px; color: #555;">
                        <?php echo esc_html($title_text); ?>
                    </h2>
                    <p style="margin: 0 0 10px;">
                        <strong><?php echo esc_html($provider_text); ?></strong>
                        <?php echo esc_html($safe_provider_label); ?><br>
                        <strong><?php echo esc_html($tracking_number_text); ?></strong>
                        <?php echo esc_html($safe_tracking_number); ?>
                    </p>
                    <p style="margin: 0;">
                        <a href="<?php echo esc_url($safe_tracking_url); ?>" target="_blank"
                            style="display: inline-block; background-color: #7f54b3; color: #ffffff; padding: 10px 15px; text-decoration: none; border-radius: 4px; font-weight: bold;">
                            <?php echo esc_html($button_text); ?>
                        </a>
                    </p>
                </div>
                <?php
            }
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
