<?php
declare(strict_types=1);

namespace WCCargoTracker\Providers;

/**
 * Class Yurtici
 *
 * Yurtiçi Kargo provider implementation.
 */
class Yurtici implements ProviderInterface
{
    /**
     * @inheritDoc
     */
    public function get_label(): string
    {
        return 'Yurtiçi Kargo';
    }

    /**
     * @inheritDoc
     */
    public function get_key(): string
    {
        return 'yurtici';
    }

    /**
     * @inheritDoc
     */
    public function get_tracking_url(string $tracking_number): string
    {
        // Standard Yurtiçi tracking URL pattern
        // Note: This is a generic pattern, might need adjustment based on specific API/Public URL changes.
        return 'https://yurticikargo.com/tr/online-servisler/gonderi-sorgula?code=' . urlencode($tracking_number);
    }
}
