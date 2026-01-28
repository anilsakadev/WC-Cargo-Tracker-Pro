<?php
declare(strict_types=1);

namespace WCCargoTracker\Security;

/**
 * Class Encryption
 *
 * Handles encryption/decryption of sensitive data like API credentials.
 * Uses WordPress AUTH_KEY and AUTH_SALT for encryption.
 */
class Encryption
{
    /**
     * Encryption method.
     */
    private const METHOD = 'aes-256-cbc';

    /**
     * Get the encryption key derived from WordPress salts.
     *
     * @return string
     */
    private static function get_key(): string
    {
        $key = '';

        if (defined('AUTH_KEY')) {
            $key .= AUTH_KEY;
        }
        if (defined('AUTH_SALT')) {
            $key .= AUTH_SALT;
        }

        // Fallback if salts are not defined (not recommended)
        if (empty($key)) {
            $key = 'wc-cargo-tracker-default-key-change-me';
        }

        // Create a consistent 32-byte key
        return hash('sha256', $key, true);
    }

    /**
     * Encrypt a value.
     *
     * @param string $value The value to encrypt.
     * @return string Base64 encoded encrypted value with IV prepended.
     */
    public static function encrypt(string $value): string
    {
        if (empty($value)) {
            return '';
        }

        // Check if OpenSSL is available
        if (!function_exists('openssl_encrypt')) {
            // Fallback: return base64 encoded (not secure, but functional)
            return base64_encode($value);
        }

        $key = self::get_key();
        $iv_length = openssl_cipher_iv_length(self::METHOD);
        $iv = openssl_random_pseudo_bytes($iv_length);

        $encrypted = openssl_encrypt($value, self::METHOD, $key, OPENSSL_RAW_DATA, $iv);

        if ($encrypted === false) {
            return '';
        }

        // Prepend IV to encrypted data and encode
        return base64_encode($iv . $encrypted);
    }

    /**
     * Decrypt a value.
     *
     * @param string $encrypted_value Base64 encoded encrypted value with IV prepended.
     * @return string Decrypted value.
     */
    public static function decrypt(string $encrypted_value): string
    {
        if (empty($encrypted_value)) {
            return '';
        }

        // Check if OpenSSL is available
        if (!function_exists('openssl_decrypt')) {
            // Fallback: return base64 decoded
            $decoded = base64_decode($encrypted_value, true);
            return $decoded !== false ? $decoded : '';
        }

        $data = base64_decode($encrypted_value, true);
        if ($data === false) {
            return '';
        }

        $key = self::get_key();
        $iv_length = openssl_cipher_iv_length(self::METHOD);

        // Check if data is long enough to contain IV
        if (strlen($data) < $iv_length) {
            return '';
        }

        $iv = substr($data, 0, $iv_length);
        $encrypted = substr($data, $iv_length);

        $decrypted = openssl_decrypt($encrypted, self::METHOD, $key, OPENSSL_RAW_DATA, $iv);

        return $decrypted !== false ? $decrypted : '';
    }

    /**
     * Check if a value appears to be encrypted.
     * Encrypted values are base64 and start with specific pattern.
     *
     * @param string $value The value to check.
     * @return bool
     */
    public static function is_encrypted(string $value): bool
    {
        if (empty($value)) {
            return false;
        }

        // Check if it's valid base64
        $decoded = base64_decode($value, true);
        if ($decoded === false) {
            return false;
        }

        // Check minimum length (IV + at least 1 block)
        $iv_length = function_exists('openssl_cipher_iv_length')
            ? openssl_cipher_iv_length(self::METHOD)
            : 16;

        return strlen($decoded) >= $iv_length + 16;
    }
}
