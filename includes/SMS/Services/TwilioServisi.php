<?php
declare(strict_types=1);

namespace WCCargoTracker\SMS\Services;

use WCCargoTracker\SMS\SMSInterface;

/**
 * Class TwilioServisi
 *
 * Real implementation of Twilio SMS API.
 * API Documentation: https://www.twilio.com/docs/sms/api
 */
class TwilioServisi implements SMSInterface
{
    private const API_BASE_URL = 'https://api.twilio.com/2010-04-01/Accounts/';

    /**
     * Last error message.
     *
     * @var string
     */
    private string $last_error = '';

    /**
     * Get the service label.
     *
     * @return string
     */
    public function get_label(): string
    {
        return 'Twilio';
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
     * Send SMS via Twilio API.
     *
     * @param string $phone_number The recipient's phone number.
     * @param string $message The message content.
     * @param array $credentials API credentials (username=SID, password=Token, sender_id=From number).
     * @return bool True on success, false on failure.
     */
    public function send(string $phone_number, string $message, array $credentials): bool
    {
        $this->last_error = '';

        $account_sid = $credentials['username'] ?? ''; // Account SID
        $auth_token = $credentials['password'] ?? '';  // Auth Token
        $from_number = $credentials['sender_id'] ?? ''; // Twilio phone number

        // Validate credentials
        if (empty($account_sid) || empty($auth_token)) {
            $this->last_error = 'Twilio: Account SID or Auth Token is missing';
            return false;
        }

        if (empty($from_number)) {
            $this->last_error = 'Twilio: From number (Sender ID) is missing';
            return false;
        }

        // Validate phone number
        $phone_number = $this->sanitize_phone_number($phone_number);
        if (empty($phone_number)) {
            $this->last_error = 'Twilio: Invalid phone number format';
            return false;
        }

        // Validate message
        if (empty($message)) {
            $this->last_error = 'Twilio: Message is empty';
            return false;
        }

        // Build API URL
        $api_url = self::API_BASE_URL . $account_sid . '/Messages.json';

        try {
            $response = wp_remote_post($api_url, [
                'timeout' => 30,
                'sslverify' => true,
                'headers' => [
                    'Authorization' => 'Basic ' . base64_encode($account_sid . ':' . $auth_token),
                    'Content-Type' => 'application/x-www-form-urlencoded',
                ],
                'body' => [
                    'To' => $phone_number,
                    'From' => $from_number,
                    'Body' => $message,
                ],
            ]);

            // Check for WordPress HTTP errors
            if (is_wp_error($response)) {
                $this->last_error = 'Twilio: HTTP Error - ' . $response->get_error_message();
                return false;
            }

            $response_code = wp_remote_retrieve_response_code($response);
            $body = wp_remote_retrieve_body($response);
            $data = json_decode($body, true);

            // Twilio returns 201 for successful message creation
            if ($response_code === 201) {
                return true;
            }

            // Handle errors
            if ($response_code >= 400) {
                $error_message = $data['message'] ?? 'Unknown error';
                $error_code = $data['code'] ?? $response_code;
                $this->last_error = 'Twilio Error [' . $error_code . ']: ' . $error_message;
                return false;
            }

            // Check for queued/sent status in response
            if (isset($data['status']) && in_array($data['status'], ['queued', 'sent', 'delivered'])) {
                return true;
            }

            // Unknown response
            $this->last_error = 'Twilio: Unexpected response - HTTP ' . $response_code;
            return false;

        } catch (\Exception $e) {
            $this->last_error = 'Twilio: Exception - ' . $e->getMessage();
            return false;
        }
    }

    /**
     * Sanitize phone number for Twilio.
     * Twilio requires E.164 format (+[country code][number]).
     *
     * @param string $phone Phone number.
     * @return string Sanitized phone number in E.164 format.
     */
    private function sanitize_phone_number(string $phone): string
    {
        // Remove all non-numeric characters except leading +
        $phone = preg_replace('/[^\d+]/', '', $phone);

        // If already in E.164 format (starts with +)
        if (strpos($phone, '+') === 0) {
            // Validate length (+ followed by 10-15 digits)
            if (preg_match('/^\+\d{10,15}$/', $phone)) {
                return $phone;
            }
        }

        // Handle Turkish numbers without country code
        if (strpos($phone, '0') === 0 && strlen($phone) === 11) {
            // Turkish format: 05xx xxx xx xx -> +905xxxxxxxxx
            return '+90' . substr($phone, 1);
        }

        // If it's just digits (10-11 chars), assume Turkish
        if (preg_match('/^5\d{9}$/', $phone)) {
            return '+90' . $phone;
        }

        // For other formats, try to add + if it looks like a valid number
        if (preg_match('/^\d{10,15}$/', $phone)) {
            return '+' . $phone;
        }

        return '';
    }
}
