<?php
declare(strict_types=1);

namespace WCCargoTracker\SMS\Services;

use WCCargoTracker\SMS\SMSInterface;

/**
 * Class NetGSMServisi
 *
 * Real implementation of NetGSM SMS API.
 * API Documentation: https://www.netgsm.com.tr/dokuman/
 */
class NetGSMServisi implements SMSInterface
{
    private const API_URL = 'https://api.netgsm.com.tr/sms/send/get/';

    /**
     * Last error message.
     *
     * @var string
     */
    private string $last_error = '';

    /**
     * NetGSM API error codes.
     *
     * @var array<int|string, string>
     */
    private const ERROR_CODES = [
        '20' => 'Message text or recipient number is empty',
        '30' => 'Invalid username, password, or IP restriction',
        '40' => 'Sender ID (msgheader) not defined for this account',
        '50' => 'Recipient number is incorrect',
        '51' => 'Recipient number is incorrect (duplicate)',
        '60' => 'Account has no SMS credit',
        '70' => 'Parameter error in the request',
        '80' => 'Query limit exceeded',
        '85' => 'Same content to same number is limited (anti-spam)',
    ];

    /**
     * Get the service label.
     *
     * @return string
     */
    public function get_label(): string
    {
        return 'NetGSM';
    }

    /**
     * Get the last error message.
     *
     * @return string
     */
    public function get_last_error(): string
    {
        return $this->last_error;
    }

    /**
     * Send SMS via NetGSM API.
     *
     * @param string $phone_number The recipient's phone number.
     * @param string $message The message content.
     * @param array $credentials API credentials (username, password, sender_id).
     * @return bool True on success, false on failure.
     */
    public function send(string $phone_number, string $message, array $credentials): bool
    {
        $this->last_error = '';

        $username = $credentials['username'] ?? '';
        $password = $credentials['password'] ?? '';
        $sender_id = $credentials['sender_id'] ?? '';

        // Validate credentials
        if (empty($username) || empty($password)) {
            $this->last_error = 'NetGSM: Username or password is missing';
            return false;
        }

        if (empty($sender_id)) {
            $this->last_error = 'NetGSM: Sender ID is missing';
            return false;
        }

        // Validate phone number
        $phone_number = $this->sanitize_phone_number($phone_number);
        if (empty($phone_number)) {
            $this->last_error = 'NetGSM: Invalid phone number';
            return false;
        }

        // Validate message
        if (empty($message)) {
            $this->last_error = 'NetGSM: Message is empty';
            return false;
        }

        // Build API URL with parameters
        $api_url = add_query_arg([
            'usercode' => $username,
            'password' => $password,
            'gsmno' => $phone_number,
            'message' => $message,
            'msgheader' => $sender_id,
        ], self::API_URL);

        try {
            $response = wp_remote_get($api_url, [
                'timeout' => 30,
                'sslverify' => true,
            ]);

            // Check for WordPress HTTP errors
            if (is_wp_error($response)) {
                $this->last_error = 'NetGSM: HTTP Error - ' . $response->get_error_message();
                return false;
            }

            $response_code = wp_remote_retrieve_response_code($response);
            if ($response_code !== 200) {
                $this->last_error = 'NetGSM: HTTP ' . $response_code . ' error';
                return false;
            }

            $body = wp_remote_retrieve_body($response);
            $body = trim($body);

            // NetGSM returns response in format: CODE JOBID or just CODE for errors
            // Successful response starts with numbers > 100 (job ID)
            // Error codes are 20-85

            // Check if response is a valid job ID (success)
            // Success format: "123456789" (just the job ID) or "00 123456789"
            if (preg_match('/^(\d{2})\s/', $body, $matches)) {
                $code = $matches[1];
                if ($code === '00') {
                    return true; // Success with "00" prefix
                }
            }

            // Check if it's just a long number (job ID = success)
            if (preg_match('/^\d{8,}$/', $body)) {
                return true;
            }

            // Check for error codes
            $first_part = explode(' ', $body)[0];
            if (isset(self::ERROR_CODES[$first_part])) {
                $this->last_error = 'NetGSM Error [' . $first_part . ']: ' . self::ERROR_CODES[$first_part];
                return false;
            }

            // Unknown response
            $this->last_error = 'NetGSM: Unknown response - ' . substr($body, 0, 100);
            return false;

        } catch (\Exception $e) {
            $this->last_error = 'NetGSM: Exception - ' . $e->getMessage();
            return false;
        }
    }

    /**
     * Sanitize phone number for NetGSM.
     * Removes non-numeric characters and handles Turkish format.
     *
     * @param string $phone Phone number.
     * @return string Sanitized phone number.
     */
    private function sanitize_phone_number(string $phone): string
    {
        // Remove all non-numeric characters except leading +
        $phone = preg_replace('/[^\d+]/', '', $phone);

        // Handle Turkish numbers
        if (strpos($phone, '+90') === 0) {
            $phone = substr($phone, 3);
        } elseif (strpos($phone, '0090') === 0) {
            $phone = substr($phone, 4);
        } elseif (strpos($phone, '90') === 0 && strlen($phone) === 12) {
            $phone = substr($phone, 2);
        }

        // Remove leading zero if present (for Turkish 10-digit format)
        if (strlen($phone) === 11 && $phone[0] === '0') {
            $phone = substr($phone, 1);
        }

        // Validate: Turkish mobile numbers should be 10 digits starting with 5
        if (strlen($phone) === 10 && $phone[0] === '5') {
            return $phone;
        }

        // For international numbers, return as-is if it looks valid
        if (strlen($phone) >= 10 && strlen($phone) <= 15) {
            return $phone;
        }

        return '';
    }
}
