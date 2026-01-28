<?php
declare(strict_types=1);

namespace WCCargoTracker\Providers;

/**
 * Interface ProviderInterface
 *
 * Defines the contract for shipping providers.
 */
interface ProviderInterface
{
    /**
     * Get the display label of the provider.
     *
     * @return string
     */
    public function get_label(): string;

    /**
     * Get the unique key/ID of the provider.
     *
     * @return string
     */
    public function get_key(): string;

    /**
     * Generate the tracking URL for a given tracking number.
     *
     * @param string $tracking_number
     * @return string
     */
    public function get_tracking_url(string $tracking_number): string;
}
