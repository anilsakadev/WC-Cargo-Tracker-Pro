<?php
declare(strict_types=1);

namespace WCCargoTracker\Security;

/**
 * Class RateLimiter
 *
 * Implements rate limiting for SMS to prevent spam and abuse.
 * Uses WordPress transients for storage.
 */
class RateLimiter
{
    /**
     * Maximum SMS per phone number per hour.
     */
    private const MAX_PER_PHONE_PER_HOUR = 3;

    /**
     * Maximum SMS per order per day.
     */
    private const MAX_PER_ORDER_PER_DAY = 5;

    /**
     * Global maximum SMS per hour (all orders combined).
     */
    private const MAX_GLOBAL_PER_HOUR = 100;

    /**
     * Minimum seconds between SMS to same phone.
     */
    private const MIN_INTERVAL_SECONDS = 60;

    /**
     * Check if SMS can be sent (not rate limited).
     *
     * @param string $phone_number Phone number.
     * @param int $order_id Order ID.
     * @return bool|string True if allowed, error message string if blocked.
     */
    public static function can_send(string $phone_number, int $order_id): bool|string
    {
        // Normalize phone number for consistent key
        $phone_key = self::normalize_phone($phone_number);

        // Check minimum interval
        $interval_check = self::check_min_interval($phone_key);
        if ($interval_check !== true) {
            return $interval_check;
        }

        // Check per-phone limit
        $phone_check = self::check_phone_limit($phone_key);
        if ($phone_check !== true) {
            return $phone_check;
        }

        // Check per-order limit
        $order_check = self::check_order_limit($order_id);
        if ($order_check !== true) {
            return $order_check;
        }

        // Check global limit
        $global_check = self::check_global_limit();
        if ($global_check !== true) {
            return $global_check;
        }

        return true;
    }

    /**
     * Record that an SMS was sent.
     *
     * @param string $phone_number Phone number.
     * @param int $order_id Order ID.
     * @return void
     */
    public static function record_send(string $phone_number, int $order_id): void
    {
        $phone_key = self::normalize_phone($phone_number);

        // Record last send time for minimum interval
        set_transient('wc_cargo_sms_last_' . $phone_key, time(), self::MIN_INTERVAL_SECONDS * 2);

        // Increment phone counter
        self::increment_counter('wc_cargo_sms_phone_' . $phone_key, HOUR_IN_SECONDS);

        // Increment order counter
        self::increment_counter('wc_cargo_sms_order_' . $order_id, DAY_IN_SECONDS);

        // Increment global counter
        self::increment_counter('wc_cargo_sms_global', HOUR_IN_SECONDS);
    }

    /**
     * Check minimum interval between SMS to same phone.
     *
     * @param string $phone_key Normalized phone key.
     * @return bool|string
     */
    private static function check_min_interval(string $phone_key): bool|string
    {
        $last_send = get_transient('wc_cargo_sms_last_' . $phone_key);

        if ($last_send !== false) {
            $elapsed = time() - (int) $last_send;
            if ($elapsed < self::MIN_INTERVAL_SECONDS) {
                $wait = self::MIN_INTERVAL_SECONDS - $elapsed;
                return sprintf(
                    __('Rate limit: Please wait %d seconds before sending another SMS to this number.', 'wc-cargo-tracker'),
                    $wait
                );
            }
        }

        return true;
    }

    /**
     * Check per-phone hourly limit.
     *
     * @param string $phone_key Normalized phone key.
     * @return bool|string
     */
    private static function check_phone_limit(string $phone_key): bool|string
    {
        $count = self::get_counter('wc_cargo_sms_phone_' . $phone_key);

        if ($count >= self::MAX_PER_PHONE_PER_HOUR) {
            return sprintf(
                __('Rate limit: Maximum %d SMS per hour to the same phone number exceeded.', 'wc-cargo-tracker'),
                self::MAX_PER_PHONE_PER_HOUR
            );
        }

        return true;
    }

    /**
     * Check per-order daily limit.
     *
     * @param int $order_id Order ID.
     * @return bool|string
     */
    private static function check_order_limit(int $order_id): bool|string
    {
        $count = self::get_counter('wc_cargo_sms_order_' . $order_id);

        if ($count >= self::MAX_PER_ORDER_PER_DAY) {
            return sprintf(
                __('Rate limit: Maximum %d SMS per day for this order exceeded.', 'wc-cargo-tracker'),
                self::MAX_PER_ORDER_PER_DAY
            );
        }

        return true;
    }

    /**
     * Check global hourly limit.
     *
     * @return bool|string
     */
    private static function check_global_limit(): bool|string
    {
        $count = self::get_counter('wc_cargo_sms_global');

        if ($count >= self::MAX_GLOBAL_PER_HOUR) {
            return __('Rate limit: Global SMS limit exceeded. Please try again later.', 'wc-cargo-tracker');
        }

        return true;
    }

    /**
     * Get counter value from transient.
     *
     * @param string $key Transient key.
     * @return int
     */
    private static function get_counter(string $key): int
    {
        $value = get_transient($key);
        return $value !== false ? (int) $value : 0;
    }

    /**
     * Increment a counter transient.
     *
     * @param string $key Transient key.
     * @param int $expiration Expiration in seconds.
     * @return void
     */
    private static function increment_counter(string $key, int $expiration): void
    {
        $current = self::get_counter($key);
        set_transient($key, $current + 1, $expiration);
    }

    /**
     * Normalize phone number for consistent key generation.
     *
     * @param string $phone Phone number.
     * @return string
     */
    private static function normalize_phone(string $phone): string
    {
        // Remove all non-numeric characters
        $normalized = preg_replace('/[^\d]/', '', $phone);

        // Create a hash for privacy (don't store full phone in transient keys)
        return md5($normalized);
    }

    /**
     * Reset rate limits for a phone number (admin use).
     *
     * @param string $phone_number Phone number.
     * @return void
     */
    public static function reset_phone_limit(string $phone_number): void
    {
        $phone_key = self::normalize_phone($phone_number);
        delete_transient('wc_cargo_sms_last_' . $phone_key);
        delete_transient('wc_cargo_sms_phone_' . $phone_key);
    }

    /**
     * Reset rate limits for an order (admin use).
     *
     * @param int $order_id Order ID.
     * @return void
     */
    public static function reset_order_limit(int $order_id): void
    {
        delete_transient('wc_cargo_sms_order_' . $order_id);
    }
}
