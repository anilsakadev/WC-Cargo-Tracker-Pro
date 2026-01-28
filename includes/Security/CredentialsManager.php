<?php
declare(strict_types=1);

namespace WCCargoTracker\Security;

/**
 * Class CredentialsManager
 *
 * Manages secure storage and retrieval of SMS API credentials.
 */
class CredentialsManager
{
    /**
     * Option keys that contain sensitive data.
     */
    private const SENSITIVE_OPTIONS = [
        'wc_cargo_tracker_sms_username',
        'wc_cargo_tracker_sms_password',
    ];

    /**
     * Initialize hooks for credential management.
     *
     * @return void
     */
    public static function init(): void
    {
        // Hook into option updates to encrypt sensitive data
        foreach (self::SENSITIVE_OPTIONS as $option) {
            add_filter('pre_update_option_' . $option, [__CLASS__, 'encrypt_on_save'], 10, 2);
        }

        // Migrate existing unencrypted credentials on admin init (once)
        add_action('admin_init', [__CLASS__, 'maybe_migrate_credentials']);
    }

    /**
     * Encrypt credential before saving to database.
     *
     * @param mixed $new_value New value.
     * @param mixed $old_value Old value.
     * @return string Encrypted value.
     */
    public static function encrypt_on_save($new_value, $old_value): string
    {
        if (empty($new_value)) {
            return '';
        }

        // Don't re-encrypt if already encrypted
        if (Encryption::is_encrypted($new_value)) {
            return $new_value;
        }

        return Encryption::encrypt((string) $new_value);
    }

    /**
     * Get decrypted credential value.
     *
     * @param string $option_name Option name.
     * @return string Decrypted value.
     */
    public static function get_credential(string $option_name): string
    {
        $value = get_option($option_name, '');

        if (empty($value)) {
            return '';
        }

        // Check if encrypted and decrypt
        if (Encryption::is_encrypted($value)) {
            return Encryption::decrypt($value);
        }

        // Return as-is if not encrypted (legacy data)
        return $value;
    }

    /**
     * Get all SMS credentials decrypted.
     *
     * @return array
     */
    public static function get_sms_credentials(): array
    {
        return [
            'username' => self::get_credential('wc_cargo_tracker_sms_username'),
            'password' => self::get_credential('wc_cargo_tracker_sms_password'),
            'sender_id' => get_option('wc_cargo_tracker_sms_sender_id', ''),
        ];
    }

    /**
     * Migrate existing unencrypted credentials to encrypted format.
     * Runs once per installation.
     *
     * @return void
     */
    public static function maybe_migrate_credentials(): void
    {
        // Check if migration has been done
        if (get_option('wc_cargo_tracker_credentials_migrated') === 'yes') {
            return;
        }

        $migrated = false;

        foreach (self::SENSITIVE_OPTIONS as $option) {
            $value = get_option($option, '');

            if (!empty($value) && !Encryption::is_encrypted($value)) {
                $encrypted = Encryption::encrypt($value);
                if (!empty($encrypted)) {
                    update_option($option, $encrypted);
                    $migrated = true;
                }
            }
        }

        // Mark migration as complete
        update_option('wc_cargo_tracker_credentials_migrated', 'yes');

        if ($migrated) {
            // Clear any cached values
            wp_cache_flush();
        }
    }

    /**
     * Check if credentials are configured.
     *
     * @return bool
     */
    public static function has_credentials(): bool
    {
        $username = self::get_credential('wc_cargo_tracker_sms_username');
        $password = self::get_credential('wc_cargo_tracker_sms_password');

        return !empty($username) && !empty($password);
    }
}
