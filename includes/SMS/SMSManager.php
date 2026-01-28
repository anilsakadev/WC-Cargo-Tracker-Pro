<?php
declare(strict_types=1);

namespace WCCargoTracker\SMS;

use WCCargoTracker\ProviderFactory;
use WCCargoTracker\SMS\Services\NetGSMServisi;
use WCCargoTracker\SMS\Services\TwilioServisi;
use WCCargoTracker\SMS\Services\VerimorServisi;
use WCCargoTracker\Security\CredentialsManager;
use WCCargoTracker\Security\RateLimiter;
use WCCargoTracker\Admin\LogManager;

/**
 * Class SMSManager
 *
 * Manages SMS triggering with smart multilingual logic and strict validation.
 */
class SMSManager
{
    /**
     * Initialize SMS hooks.
     *
     * @return void
     */
    public static function init(): void
    {
        // Automatic hook removed. Triggered manually from OrderMetaBox.
    }

    /**
     * Trigger SMS when order status changes to Shipped.
     *
     * @param int $order_id Order ID.
     * @param bool $force Force send (bypass duplicate check).
     * @return void
     */
    public static function trigger_sms_on_shipped(int $order_id, bool $force = false): void
    {
        // Check DOING_AUTOSAVE
        if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
            return;
        }

        // Check test mode first (test mode bypasses SMS enabled check)
        $test_mode = get_option('wc_cargo_tracker_sms_test_mode') === 'yes';

        // 1. Check Global Enable (skip if test mode is active)
        if (!$test_mode) {
            $enabled = get_option('wc_cargo_tracker_sms_enabled');
            if ('yes' !== $enabled) {
                return;
            }
        }

        $order = wc_get_order($order_id);
        if (!$order) {
            return;
        }

        // Gather Data (Even if empty, for logging)
        $tracking_number = $order->get_meta('_tracking_number');
        $billing_phone = $order->get_billing_phone();
        $is_duplicate = ('yes' === $order->get_meta('_sms_sent_success'));

        // TEST MODE LOGGING (Priority: High)
        // Writes log regardless of validation errors to ensure visibility
        if ($test_mode) {
            $log_entry = [
                'time' => current_time('mysql'),
                'phone' => $billing_phone ?: 'No Phone',
                'locale' => $order->get_meta('_wpml_language') ?: $order->get_meta('_locale') ?: 'default',
                'provider' => get_option('wc_cargo_tracker_sms_provider', 'unknown'),
                'message' => "Tracking: {$tracking_number} | Force: " . ($force ? 'Yes' : 'No') . " | Duplicate: " . ($is_duplicate ? 'Yes' : 'No'),
                'type' => 'SMS (Test Mode)'
            ];

            // Get existing logs
            $logs = get_option('wc_cargo_tracker_test_logs', '[]');
            $logs = json_decode($logs, true);
            if (!is_array($logs)) {
                $logs = [];
            }

            // Append new log (unshift)
            array_unshift($logs, $log_entry);
            if (count($logs) > 50)
                $logs = array_slice($logs, 0, 50);

            update_option('wc_cargo_tracker_test_logs', json_encode($logs), false);
            wp_cache_delete('wc_cargo_tracker_test_logs', 'options');

            // Allow flow to continue ONLY if valid, but we already logged.
            // If validation fails below, we simply return, but log is saved.
        }

        // 2. Strict Data Validation
        if (empty($tracking_number)) {
            return;
        }

        // 3. Duplicate Prevention
        if (!$force && $is_duplicate) {
            return;
        }

        // 4. Billing Phone Check
        if (empty($billing_phone)) {
            return;
        }

        // 4.5 Rate Limiting Check (skip in test mode)
        if (!$test_mode) {
            $rate_check = RateLimiter::can_send($billing_phone, $order_id);
            if ($rate_check !== true) {
                // Log rate limit hit
                self::log_sms_attempt([
                    'time' => current_time('mysql'),
                    'phone' => $billing_phone,
                    'locale' => $order->get_meta('_wpml_language') ?: $order->get_meta('_locale') ?: 'default',
                    'provider' => get_option('wc_cargo_tracker_sms_provider', 'unknown'),
                    'message' => "Rate Limited | {$rate_check} | Tracking: {$tracking_number}",
                    'type' => 'Rate Limit',
                    'status' => 'blocked',
                ]);
                return;
            }
        }

        // 5. Smart Language Logic & Template
        $order_locale = $order->get_meta('_wpml_language');
        if (!$order_locale)
            $order_locale = $order->get_meta('_locale');
        if (!$order_locale)
            $order_locale = get_option('wc_cargo_tracker_language', 'en_US');

        $template_option_key = 'wc_cargo_tracker_sms_template';
        if (strpos($order_locale, 'tr') !== false) {
            $template_option_key = 'wc_cargo_tracker_sms_template_tr_TR';
        } elseif (strpos($order_locale, 'de') !== false) {
            $template_option_key = 'wc_cargo_tracker_sms_template_de_DE';
        } elseif (strpos($order_locale, 'es') !== false) {
            $template_option_key = 'wc_cargo_tracker_sms_template_es_ES';
        } elseif (strpos($order_locale, 'pl') !== false) {
            $template_option_key = 'wc_cargo_tracker_sms_template_pl_PL';
        } elseif (strpos($order_locale, 'ru') !== false) {
            $template_option_key = 'wc_cargo_tracker_sms_template_ru_RU';
        }

        $template = get_option($template_option_key);
        if (empty($template)) {
            $template = get_option('wc_cargo_tracker_sms_template', 'Order #{order_id} shipped. Tracking: {tracking_number}');
        }

        // 6. Variable Preparation
        $tracking_url = '';
        $cargo_provider_key = $order->get_meta('_cargo_provider');
        if ($cargo_provider_key) {
            $provider_obj = ProviderFactory::get_provider($cargo_provider_key);
            if ($provider_obj) {
                $tracking_url = $provider_obj->get_tracking_url($tracking_number);
            }
        }

        $message = str_replace(
            ['{tracking_number}', '{tracking_url}', '{order_id}', '{customer_name}'],
            [$tracking_number, $tracking_url, $order->get_id(), $order->get_formatted_billing_full_name()],
            $template
        );

        // 7. Get Credentials & Send (Real Send or Update Meta in Test Mode)
        if ($test_mode) {
            // Already logged above. Just mark as sent to simulate full flow.
            $order->update_meta_data('_sms_sent_success', 'yes');
            $order->save();
            return;
        }

        $provider_key = get_option('wc_cargo_tracker_sms_provider');

        // Get credentials with decryption
        $credentials = CredentialsManager::get_sms_credentials();

        $service = self::get_service($provider_key);
        $sent = false;
        $error_message = '';

        if ($service) {
            try {
                $sent = $service->send($billing_phone, $message, $credentials);

                if ($sent) {
                    $order->update_meta_data('_sms_sent_success', 'yes');
                    $order->save();

                    // Record successful send for rate limiting
                    RateLimiter::record_send($billing_phone, $order_id);
                } else {
                    // Get detailed error from service
                    $error_message = $service->get_last_error();
                    if (empty($error_message)) {
                        $error_message = 'SMS could not be sent (unknown error)';
                    }
                }
            } catch (\Exception $e) {
                $error_message = 'Exception: ' . $e->getMessage();
            } catch (\Error $e) {
                $error_message = 'Fatal Error: ' . $e->getMessage();
            }
        } else {
            $error_message = 'SMS service not found: ' . $provider_key;
        }

        // Log real SMS attempt with detailed error information
        self::log_sms_attempt([
            'time' => current_time('mysql'),
            'phone' => $billing_phone,
            'locale' => $order->get_meta('_wpml_language') ?: $order->get_meta('_locale') ?: 'default',
            'provider' => $provider_key ?: 'unknown',
            'message' => $sent
                ? "Success | Tracking: {$tracking_number}"
                : "Failed | {$error_message} | Tracking: {$tracking_number}",
            'type' => 'Real SMS',
            'status' => $sent ? 'success' : 'failed',
        ]);
    }

    /**
     * Log SMS attempt using LogManager.
     *
     * @param array $log_entry Log entry data.
     * @return void
     */
    private static function log_sms_attempt(array $log_entry): void
    {
        LogManager::add_log($log_entry);
    }

    /**
     * Get SMS Service instance.
     *
     * @param string $key
     * @return SMSInterface|null
     */
    private static function get_service(string $key): ?SMSInterface
    {
        switch ($key) {
            case 'netgsm':
                return new NetGSMServisi();
            case 'twilio':
                return new TwilioServisi();
            case 'verimor':
                return new VerimorServisi();
            default:
                return null;
        }
    }
}
