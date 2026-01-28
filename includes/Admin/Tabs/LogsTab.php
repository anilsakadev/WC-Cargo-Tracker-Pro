<?php
declare(strict_types=1);

namespace WCCargoTracker\Admin\Tabs;

use WCCargoTracker\Admin\LogManager;

/**
 * Class LogsTab
 *
 * Displays system logs for the plugin with statistics.
 */
class LogsTab
{
    /**
     * Render the logs page.
     *
     * @return void
     */
    public static function render_page(): void
    {
        // Check for cleared message
        if (isset($_GET['cleared']) && $_GET['cleared'] === '1') {
            echo '<div class="updated notice is-dismissible"><p>' . esc_html__('All logs have been cleared.', 'wc-cargo-tracker') . '</p></div>';
        }

        // Get logs and stats
        $recent_logs = LogManager::get_logs();
        $stats = LogManager::get_stats();

        // Generate clear logs URL with nonce
        $clear_url = wp_nonce_url(
            admin_url('admin-post.php?action=wc_cargo_tracker_clear_logs'),
            'wc_cargo_tracker_clear_logs'
        );

        ?>
        <div class="wrap">
            <!-- Statistics Cards -->
            <div style="display: flex; gap: 15px; margin-bottom: 20px; flex-wrap: wrap;">
                <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: #fff; padding: 20px; border-radius: 8px; min-width: 150px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                    <div style="font-size: 32px; font-weight: bold;"><?php echo esc_html($stats['total']); ?></div>
                    <div style="opacity: 0.9;"><?php esc_html_e('Total Logs', 'wc-cargo-tracker'); ?></div>
                </div>
                <div style="background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%); color: #fff; padding: 20px; border-radius: 8px; min-width: 150px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                    <div style="font-size: 32px; font-weight: bold;"><?php echo esc_html($stats['success']); ?></div>
                    <div style="opacity: 0.9;"><?php esc_html_e('Successful', 'wc-cargo-tracker'); ?></div>
                </div>
                <div style="background: linear-gradient(135deg, #eb3349 0%, #f45c43 100%); color: #fff; padding: 20px; border-radius: 8px; min-width: 150px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                    <div style="font-size: 32px; font-weight: bold;"><?php echo esc_html($stats['failed']); ?></div>
                    <div style="opacity: 0.9;"><?php esc_html_e('Failed', 'wc-cargo-tracker'); ?></div>
                </div>
                <div style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: #fff; padding: 20px; border-radius: 8px; min-width: 150px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                    <div style="font-size: 32px; font-weight: bold;"><?php echo esc_html($stats['rate_limited']); ?></div>
                    <div style="opacity: 0.9;"><?php esc_html_e('Rate Limited', 'wc-cargo-tracker'); ?></div>
                </div>
                <div style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); color: #fff; padding: 20px; border-radius: 8px; min-width: 150px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                    <div style="font-size: 32px; font-weight: bold;"><?php echo esc_html($stats['test_mode']); ?></div>
                    <div style="opacity: 0.9;"><?php esc_html_e('Test Mode', 'wc-cargo-tracker'); ?></div>
                </div>
            </div>

            <!-- Log Retention Info -->
            <div style="background: #f0f6fc; border: 1px solid #c8d7e1; padding: 12px 15px; margin-bottom: 20px; border-radius: 4px;">
                <span class="dashicons dashicons-info" style="color: #0073aa;"></span>
                <?php
                printf(
                    esc_html__('Logs are automatically cleaned up after %d days. Maximum %d entries are kept.', 'wc-cargo-tracker'),
                    30,
                    500
                );
                ?>
                <?php if ($stats['oldest']): ?>
                    <br>
                    <small style="color: #666;">
                        <?php
                        printf(
                            esc_html__('Oldest log: %s | Newest log: %s', 'wc-cargo-tracker'),
                            esc_html($stats['oldest']),
                            esc_html($stats['newest'])
                        );
                        ?>
                    </small>
                <?php endif; ?>
            </div>

            <!-- Clear Logs Button -->
            <?php if (!empty($recent_logs)): ?>
                <p>
                    <a href="<?php echo esc_url($clear_url); ?>" class="button button-secondary" onclick="return confirm('<?php esc_attr_e('Are you sure you want to clear all logs?', 'wc-cargo-tracker'); ?>');">
                        <span class="dashicons dashicons-trash" style="vertical-align: middle;"></span>
                        <?php esc_html_e('Clear All Logs', 'wc-cargo-tracker'); ?>
                    </a>
                </p>
            <?php endif; ?>

            <!-- Logs Table -->
            <?php if (!empty($recent_logs)): ?>
                <div style="background: #fff; border: 1px solid #ccd0d4; margin-top: 10px; box-shadow: 0 1px 1px rgba(0,0,0,0.04); overflow-x: auto;">
                    <table class="widefat striped">
                        <thead>
                            <tr>
                                <th style="width: 150px;"><?php esc_html_e('Date', 'wc-cargo-tracker'); ?></th>
                                <th style="width: 100px;"><?php esc_html_e('Status', 'wc-cargo-tracker'); ?></th>
                                <th style="width: 150px;"><?php esc_html_e('Recipient', 'wc-cargo-tracker'); ?></th>
                                <th style="width: 120px;"><?php esc_html_e('Provider', 'wc-cargo-tracker'); ?></th>
                                <th><?php esc_html_e('Message / Error', 'wc-cargo-tracker'); ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recent_logs as $log): ?>
                                <?php
                                $time = $log['time'] ?? '-';
                                $phone = $log['phone'] ?? $log['email'] ?? '-';
                                $msg = $log['message'] ?? '-';
                                $locale = $log['locale'] ?? '-';
                                $provider = $log['provider'] ?? '-';
                                $type = $log['type'] ?? 'SMS';
                                $status = $log['status'] ?? '';

                                // Status badge styling
                                $status_style = match ($status) {
                                    'success' => 'background: #d4edda; color: #155724; padding: 3px 8px; border-radius: 3px; font-size: 11px;',
                                    'failed' => 'background: #f8d7da; color: #721c24; padding: 3px 8px; border-radius: 3px; font-size: 11px;',
                                    'blocked' => 'background: #fff3cd; color: #856404; padding: 3px 8px; border-radius: 3px; font-size: 11px;',
                                    default => 'background: #e2e3e5; color: #383d41; padding: 3px 8px; border-radius: 3px; font-size: 11px;',
                                };
                                $status_label = match ($status) {
                                    'success' => __('Success', 'wc-cargo-tracker'),
                                    'failed' => __('Failed', 'wc-cargo-tracker'),
                                    'blocked' => __('Blocked', 'wc-cargo-tracker'),
                                    default => $type,
                                };
                                ?>
                                <tr>
                                    <td>
                                        <small><?php echo esc_html($time); ?></small>
                                    </td>
                                    <td>
                                        <span style="<?php echo esc_attr($status_style); ?>">
                                            <?php echo esc_html($status_label); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <strong><?php echo esc_html($phone); ?></strong><br>
                                        <small style="color: #666;"><?php echo esc_html($locale); ?></small>
                                    </td>
                                    <td>
                                        <?php echo esc_html(ucfirst($provider)); ?>
                                    </td>
                                    <td style="font-family: monospace; font-size: 12px; word-break: break-all;">
                                        <?php echo esc_html($msg); ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="notice notice-info inline" style="margin-top: 20px;">
                    <p><?php esc_html_e('No logs found yet. Send a test SMS or enable test mode to see logs here.', 'wc-cargo-tracker'); ?></p>
                </div>
            <?php endif; ?>
        </div>
        <?php
    }
}
