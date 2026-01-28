<?php
declare(strict_types=1);

namespace WCCargoTracker\SMS;

/**
 * Interface SMSInterface
 *
 * Contract for SMS service providers.
 */
interface SMSInterface
{
    /**
     * Send an SMS message.
     *
     * @param string $phone_number The recipient's phone number.
     * @param string $message The message content.
     * @param array $credentials API credentials.
     * @return bool True on success, false on failure.
     */
    public function send(string $phone_number, string $message, array $credentials): bool;

    /**
     * Get the service label.
     *
     * @return string
     */
    public function get_label(): string;

    /**
     * Get the last error message if send() returned false.
     *
     * @return string Error message or empty string if no error.
     */
    public function get_last_error(): string;
}
