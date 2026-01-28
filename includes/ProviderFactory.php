<?php
declare(strict_types=1);

namespace WCCargoTracker;

use WCCargoTracker\Providers\ProviderInterface;
use WCCargoTracker\Providers\CustomProvider;
use WCCargoTracker\Providers\ProviderLibrary;

/**
 * Class ProviderFactory
 *
 * Factory class to manage shipping providers using a static library and custom user providers.
 */
class ProviderFactory
{
    /**
     * Get a provider instance by key.
     *
     * @param string $key The provider key.
     * @return ProviderInterface|null The provider instance or null if not found.
     */
    public static function get_provider(string $key): ?ProviderInterface
    {
        // Check Library
        $library = ProviderLibrary::get_all();
        if (isset($library[$key])) {
            $data = $library[$key];
            return new CustomProvider($key, $data['label'], $data['url']);
        }

        // Check Custom Providers
        $customs = get_option('wc_cargo_tracker_custom_providers', []);
        if (isset($customs[$key])) {
            $data = $customs[$key];
            return new CustomProvider($key, $data['label'], $data['url']);
        }

        return null;
    }

    /**
     * Get all available provider options (key => label).
     *
     * @return array<string, string> Array of provider keys and labels.
     */
    public static function get_provider_options(): array
    {
        $options = [];

        // Library
        $library = ProviderLibrary::get_all();
        foreach ($library as $key => $data) {
            $options[$key] = $data['label'];
        }

        // Custom
        $customs = get_option('wc_cargo_tracker_custom_providers', []);
        if (is_array($customs)) {
            foreach ($customs as $key => $data) {
                $options[$key] = $data['label'];
            }
        }

        // Allow external modification via filters
        return apply_filters('wc_cargo_tracker_providers', $options);
    }
}
