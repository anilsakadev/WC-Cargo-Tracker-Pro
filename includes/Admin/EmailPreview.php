<?php
declare(strict_types=1);

namespace WCCargoTracker\Admin;

use WCCargoTracker\Emails\EmailIntegrator;

/**
 * Class EmailPreview
 *
 * Handles email preview rendering.
 */
class EmailPreview
{
    /**
     * Init hooks.
     */
    public static function init(): void
    {
        add_action('admin_post_wc_cargo_tracker_preview_email', [__CLASS__, 'render_preview']);
    }

    /**
     * Multilingual strings for preview.
     */
    private static array $strings = [
        'en_US' => [
            'title' => 'Shipping Tracking Information',
            'button' => 'Track My Package',
            'provider' => 'Carrier:',
            'tracking_number' => 'Tracking Number:',
            'dear_customer' => 'Dear Customer,',
            'email_content' => 'Your order has been shipped. Here are the tracking details:',
            'thanks' => 'Thanks for shopping with us!',
        ],
        'tr_TR' => [
            'title' => 'Kargo Takip Bilgileri',
            'button' => 'Kargom Nerede?',
            'provider' => 'Kargo Firması:',
            'tracking_number' => 'Takip Numarası:',
            'dear_customer' => 'Sayın Müşterimiz,',
            'email_content' => 'Siparişiniz kargoya verildi. Takip bilgileri aşağıdadır:',
            'thanks' => 'Bizi tercih ettiğiniz için teşekkürler!',
        ],
        'de_DE' => [
            'title' => 'Sendungsverfolgung',
            'button' => 'Sendung verfolgen',
            'provider' => 'Versanddienstleister:',
            'tracking_number' => 'Sendungsnummer:',
            'dear_customer' => 'Sehr geehrter Kunde,',
            'email_content' => 'Ihre Bestellung wurde versandt. Hier sind die Tracking-Details:',
            'thanks' => 'Vielen Dank für Ihren Einkauf!',
        ],
        'es_ES' => [
            'title' => 'Información de Seguimiento',
            'button' => '¿Dónde está mi paquete?',
            'provider' => 'Transportista:',
            'tracking_number' => 'Número de seguimiento:',
            'dear_customer' => 'Estimado cliente,',
            'email_content' => 'Su pedido ha sido enviado. Aquí están los detalles de seguimiento:',
            'thanks' => '¡Gracias por comprar con nosotros!',
        ],
        'pl_PL' => [
            'title' => 'Informacje o śledzeniu przesyłki',
            'button' => 'Śledź paczkę',
            'provider' => 'Przewoźnik:',
            'tracking_number' => 'Numer śledzenia:',
            'dear_customer' => 'Drogi Kliencie,',
            'email_content' => 'Twoje zamówienie zostało wysłane. Oto szczegóły śledzenia:',
            'thanks' => 'Dziękujemy za zakupy!',
        ],
        'ru_RU' => [
            'title' => 'Информация об отслеживании',
            'button' => 'Отследить посылку',
            'provider' => 'Перевозчик:',
            'tracking_number' => 'Номер отслеживания:',
            'dear_customer' => 'Уважаемый клиент,',
            'email_content' => 'Ваш заказ отправлен. Вот данные для отслеживания:',
            'thanks' => 'Спасибо за покупку!',
        ],
    ];

    /**
     * Get string by key and locale.
     */
    private static function get_string(string $key, string $locale): string
    {
        return self::$strings[$locale][$key] ?? self::$strings['en_US'][$key] ?? '';
    }

    /**
     * Render the preview.
     */
    public static function render_preview(): void
    {
        if (!current_user_can('manage_woocommerce')) {
            wp_die('Unauthorized');
        }

        // Get plugin language setting
        $locale = get_option('wc_cargo_tracker_language', 'en_US');
        if (!isset(self::$strings[$locale])) {
            $locale = 'en_US';
        }

        $title_text = self::get_string('title', $locale);
        $button_text = self::get_string('button', $locale);
        $provider_text = self::get_string('provider', $locale);
        $tracking_number_text = self::get_string('tracking_number', $locale);
        $dear_customer = self::get_string('dear_customer', $locale);
        $email_content = self::get_string('email_content', $locale);
        $thanks = self::get_string('thanks', $locale);

        $provider_label = 'Yurtiçi Kargo';
        $tracking_number = '1234567890123';
        $tracking_url = 'https://yurticikargo.com/takip/1234567890123';

        ?>
        <!DOCTYPE html>
        <html>

        <head>
            <meta charset="UTF-8">
            <style>
                body {
                    background: #f7f7f7;
                    padding: 50px;
                    font-family: sans-serif;
                }

                .email-container {
                    background: #fff;
                    max-width: 600px;
                    margin: 0 auto;
                    padding: 20px;
                    border: 1px solid #e5e5e5;
                }

                .lang-badge {
                    display: inline-block;
                    background: #0073aa;
                    color: #fff;
                    padding: 4px 10px;
                    border-radius: 3px;
                    font-size: 12px;
                    margin-bottom: 20px;
                }
            </style>
        </head>

        <body>
            <div class="email-container">
                <span class="lang-badge">Preview Language: <?php echo esc_html($locale); ?></span>

                <p><?php echo esc_html($dear_customer); ?></p>
                <p><?php echo esc_html($email_content); ?></p>

                <div
                    style="margin-top: 20px; margin-bottom: 20px; padding: 15px; border: 1px solid #e5e5e5; background-color: #f9f9f9;">
                    <h2 style="font-size: 18px; margin-bottom: 10px; color: #555;">
                        <?php echo esc_html($title_text); ?>
                    </h2>
                    <p style="margin: 0 0 10px;">
                        <strong><?php echo esc_html($provider_text); ?></strong>
                        <?php echo esc_html($provider_label); ?><br>
                        <strong><?php echo esc_html($tracking_number_text); ?></strong>
                        <?php echo esc_html($tracking_number); ?>
                    </p>
                    <p style="margin: 0;">
                        <a href="<?php echo esc_url($tracking_url); ?>" target="_blank"
                            style="display: inline-block; background-color: #7f54b3; color: #ffffff; padding: 10px 15px; text-decoration: none; border-radius: 4px; font-weight: bold;">
                            <?php echo esc_html($button_text); ?>
                        </a>
                    </p>
                </div>

                <p><?php echo esc_html($thanks); ?></p>
            </div>
        </body>

        </html>
        <?php
        exit;
    }
}
