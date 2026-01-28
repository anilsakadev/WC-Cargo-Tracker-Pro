<?php
declare(strict_types=1);

namespace WCCargoTracker\Admin;

/**
 * Class LogManager
 *
 * Manages log retention, cleanup, and scheduled maintenance.
 */
class LogManager
{
    /**
     * Maximum number of log entries to keep.
     */
    private const MAX_LOG_ENTRIES = 500;

    /**
     * Maximum age of log entries in days.
     */
    private const MAX_LOG_AGE_DAYS = 30;

    /**
     * Cron hook name.
     */
    private const CRON_HOOK = 'wc_cargo_tracker_log_cleanup';

    /**
     * Initialize log manager hooks.
     *
     * @return void
     */
    public static function init(): void
    {
        // Schedule cleanup cron
        add_action('init', [__CLASS__, 'schedule_cleanup']);

        // Handle cleanup action
        add_action(self::CRON_HOOK, [__CLASS__, 'run_cleanup']);

        // Add manual cleanup action
        add_action('admin_post_wc_cargo_tracker_clear_logs', [__CLASS__, 'handle_clear_logs']);
    }

    /**
     * Schedule the cleanup cron job.
     *
     * @return void
     */
    public static function schedule_cleanup(): void
    {
        if (!wp_next_scheduled(self::CRON_HOOK)) {
            wp_schedule_event(time(), 'daily', self::CRON_HOOK);
        }
    }

    /**
     * Unschedule the cleanup cron job (for deactivation).
     *
     * @return void
     */
    public static function unschedule_cleanup(): void
    {
        $timestamp = wp_next_scheduled(self::CRON_HOOK);
        if ($timestamp) {
            wp_unschedule_event($timestamp, self::CRON_HOOK);
        }
    }

    /**
     * Run log cleanup.
     *
     * @return int Number of entries removed.
     */
    public static function run_cleanup(): int
    {
        $logs = self::get_logs();
        $original_count = count($logs);

        if ($original_count === 0) {
            return 0;
        }

        $cutoff_date = date('Y-m-d H:i:s', strtotime('-' . self::MAX_LOG_AGE_DAYS . ' days'));
        $cleaned_logs = [];

        foreach ($logs as $log) {
            // Skip entries older than retention period
            if (isset($log['time']) && $log['time'] < $cutoff_date) {
                continue;
            }
            $cleaned_logs[] = $log;
        }

        // Enforce maximum entry limit
        if (count($cleaned_logs) > self::MAX_LOG_ENTRIES) {
            $cleaned_logs = array_slice($cleaned_logs, 0, self::MAX_LOG_ENTRIES);
        }

        // Save cleaned logs
        self::save_logs($cleaned_logs);

        $removed = $original_count - count($cleaned_logs);

        // Log the cleanup action itself
        if ($removed > 0) {
            error_log(sprintf(
                'WC Cargo Tracker: Log cleanup removed %d entries (kept %d)',
                $removed,
                count($cleaned_logs)
            ));
        }

        return $removed;
    }

    /**
     * Get all logs.
     *
     * @return array
     */
    public static function get_logs(): array
    {
        $logs = get_option('wc_cargo_tracker_test_logs', '[]');
        $logs = json_decode($logs, true);

        return is_array($logs) ? $logs : [];
    }

    /**
     * Save logs.
     *
     * @param array $logs Log entries.
     * @return void
     */
    public static function save_logs(array $logs): void
    {
        update_option('wc_cargo_tracker_test_logs', json_encode($logs), false);
        wp_cache_delete('wc_cargo_tracker_test_logs', 'options');
    }

    /**
     * Add a log entry with automatic cleanup.
     *
     * @param array $entry Log entry.
     * @return void
     */
    public static function add_log(array $entry): void
    {
        $logs = self::get_logs();

        // Add new entry at the beginning
        array_unshift($logs, $entry);

        // Enforce max entries
        if (count($logs) > self::MAX_LOG_ENTRIES) {
            $logs = array_slice($logs, 0, self::MAX_LOG_ENTRIES);
        }

        self::save_logs($logs);
    }

    /**
     * Handle manual clear logs request.
     *
     * @return void
     */
    public static function handle_clear_logs(): void
    {
        // Verify permissions
        if (!current_user_can('manage_woocommerce')) {
            wp_die(__('You do not have permission to perform this action.', 'wc-cargo-tracker'));
        }

        // Verify nonce
        if (!isset($_GET['_wpnonce']) || !wp_verify_nonce($_GET['_wpnonce'], 'wc_cargo_tracker_clear_logs')) {
            wp_die(__('Security verification failed.', 'wc-cargo-tracker'));
        }

        // Clear all logs
        self::save_logs([]);

        // Redirect back with success message
        wp_redirect(add_query_arg([
            'page' => 'wc-cargo-tracker',
            'tab' => 'logs',
            'cleared' => '1'
        ], admin_url('admin.php')));
        exit;
    }

    /**
     * Get log statistics.
     *
     * @return array
     */
    public static function get_stats(): array
    {
        $logs = self::get_logs();

        $stats = [
            'total' => count($logs),
            'success' => 0,
            'failed' => 0,
            'rate_limited' => 0,
            'test_mode' => 0,
            'oldest' => null,
            'newest' => null,
        ];

        foreach ($logs as $log) {
            $status = $log['status'] ?? '';
            $type = $log['type'] ?? '';

            if ($status === 'success') {
                $stats['success']++;
            } elseif ($status === 'failed') {
                $stats['failed']++;
            } elseif ($status === 'blocked' || $type === 'Rate Limit') {
                $stats['rate_limited']++;
            } elseif ($type === 'SMS (Test Mode)') {
                $stats['test_mode']++;
            }

            // Track date range
            if (isset($log['time'])) {
                if ($stats['oldest'] === null || $log['time'] < $stats['oldest']) {
                    $stats['oldest'] = $log['time'];
                }
                if ($stats['newest'] === null || $log['time'] > $stats['newest']) {
                    $stats['newest'] = $log['time'];
                }
            }
        }

        return $stats;
    }
}
