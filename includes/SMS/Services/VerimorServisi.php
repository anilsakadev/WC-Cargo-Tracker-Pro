<?php
declare(strict_types=1);

namespace WCCargoTracker\SMS\Services;

use WCCargoTracker\SMS\SMSInterface;

/**
 * Class VerimorServisi
 *
 * Real implementation of Verimor SMS API.
 * API Documentation: https://www.verimor.com.tr/api-dokumantasyonu/
 */
class VerimorServisi implements SMSInterface
{
    private const API_URL = 'https://sms.verimor.com.tr/v2/send.json';

    /**
     * Last error message.
     *
     * @var string
     */
    private string $last_error = '';

    /**
     * Verimor API error codes.
     *
     * @var array<int, string>
     */
    private const ERROR_CODES = [
        101 => 'Account not found or incorrect password',
        102 => 'Credit limit not defined',
        103 => 'Sender ID not approved',
        104 => 'Invalid message content',
        105 => 'Invalid recipient number',
        106 => 'Scheduled time is in the past',
        107 => 'Sender ID exceeds 11 characters',
        108 => 'Invalid scheduled time format',
        109 => 'Insufficient credits',
        110 => 'Invalid data center selection',
        111 => 'Message content is too long',
        112 => 'Invalid parameter format',
        113 => 'API access not allowed for this account',
        114 => 'Invalid message encoding',
        115 => 'Account temporarily blocked',
    ];

    /**
     * Get the service label.
     *
     * @return string
     */
    public function get_label(): string
    {
        return 'Verimor';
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
     * Send SMS via Verimor API.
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
            $this->last_error = 'Verimor: Username or password is missing';
            return false;
        }

        if (empty($sender_id)) {
            $this->last_error = 'Verimor: Sender ID is missing';
            return false;
        }

        // Sender ID max 11 chars
        if (strlen($sender_id) > 11) {
            $this->last_error = 'Verimor: Sender ID must be 11 characters or less';
            return false;
        }

        // Validate phone number
        $phone_number = $this->sanitize_phone_number($phone_number);
        if (empty($phone_number)) {
            $this->last_error = 'Verimor: Invalid phone number';
            return false;
        }

        // Validate message
        if (empty($message)) {
            $this->last_error = 'Verimor: Message is empty';
            return false;
        }

        // Build request body
        $body = [
            'username' => $username,
            'password' => $password,
            'source_addr' => $sender_id,
            'messages' => [
                [
                    'msg' => $message,
                    'dest' => $phone_number,
                ]
            ]
        ];

        try {
            $response = wp_remote_post(self::API_URL, [
                'timeout' => 30,
                'sslverify' => true,
                'headers' => [
                    'Content-Type' => 'application/json',
                ],
                'body' => wp_json_encode($body),
            ]);

            // Check for WordPress HTTP errors
            if (is_wp_error($response)) {
                $this->last_error = 'Verimor: HTTP Error - ' . $response->get_error_message();
                return false;
            }

            $response_code = wp_remote_retrieve_response_code($response);
            $response_body = wp_remote_retrieve_body($response);
            $data = json_decode($response_body, true);

            // Verimor returns 200 for successful requests
            if ($response_code === 200) {
                // Check if response contains success indicator
                if (isset($data['status']) && $data['status'] === 'ok') {
                    return true;
                }

                // If there's a message_id, it's successful
                if (isset($data['message_id']) || isset($data['messages'])) {
                    return true;
                }

                // Some success responses don't have status field
                if (!isset($data['error'])) {
                    return true;
                }
            }

            // Handle errors
            if ($response_code >= 400 || isset($data['error'])) {
                $error_code = $data['error'] ?? $response_code;
                $error_message = self::ERROR_CODES[$error_code] ?? ($data['error_message'] ?? 'Unknown error');
                $this->last_error = 'Verimor Error [' . $error_code . ']: ' . $error_message;
                return false;
            }

            // Unknown response
            $this->last_error = 'Verimor: Unexpected response - HTTP ' . $response_code;
            return false;

        } catch (\Exception $e) {
            $this->last_error = 'Verimor: Exception - ' . $e->getMessage();
            return false;
        }
    }

    /**
     * Sanitize phone number for Verimor.
     * Verimor accepts Turkish numbers in format: 905xxxxxxxxx
     *
     * @param string $phone Phone number.
     * @return string Sanitized phone number.
     */
    private function sanitize_phone_number(string $phone): string
    {
        // Remove all non-numeric characters except leading +
        $phone = preg_replace('/[^\d+]/', '', $phone);

        // Handle various formats
        if (strpos($phone, '+90') === 0) {
            $phone = substr($phone, 1); // Remove +, keep 90
        } elseif (strpos($phone, '0090') === 0) {
            $phone = substr($phone, 2); // Remove 00, keep 90
        } elseif (strpos($phone, '0') === 0 && strlen($phone) === 11) {
            // Turkish format: 05xx -> 905xx
            $phone = '90' . substr($phone, 1);
        } elseif (preg_match('/^5\d{9}$/', $phone)) {
            // Just mobile number without code
            $phone = '90' . $phone;
        }

        // Validate: should be 905xxxxxxxxx format (12 digits)
        if (preg_match('/^90[5][0-9]{9}$/', $phone)) {
            return $phone;
        }

        // For international numbers, accept if it looks valid
        if (preg_match('/^\d{10,15}$/', $phone)) {
            return $phone;
        }

        return '';
    }
}
