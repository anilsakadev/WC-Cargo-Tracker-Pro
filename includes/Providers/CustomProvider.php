<?php
declare(strict_types=1);

namespace WCCargoTracker\Providers;

/**
 * Class CustomProvider
 *
 * Handles custom providers defined via settings.
 */
class CustomProvider implements ProviderInterface
{

    /**
     * @var string
     */
    private string $key;

    /**
     * @var string
     */
    private string $label;

    /**
     * @var string
     */
    private string $url_template;

    /**
     * CustomProvider constructor.
     *
     * @param string $key Unique key for the provider.
     * @param string $label Display name.
     * @param string $url_template URL template containing {tracking_number}.
     */
    public function __construct(string $key, string $label, string $url_template)
    {
        $this->key = $key;
        $this->label = $label;
        $this->url_template = $url_template;
    }

    /**
     * @inheritDoc
     */
    public function get_label(): string
    {
        return $this->label;
    }

    /**
     * @inheritDoc
     */
    public function get_key(): string
    {
        return $this->key;
    }

    /**
     * @inheritDoc
     */
    public function get_tracking_url(string $tracking_number): string
    {
        // Safe fallback if template is empty or invalid
        if (empty($this->url_template)) {
            return '#';
        }

        // Check if {tracking_number} placeholder exists, if not append it or handle gracefully
        // The user asked for a safe default.
        if (!str_contains($this->url_template, '{tracking_number}')) {
            // If no placeholder, maybe just append it? Or return as is?
            // Returning as is usually meaningless if it's a fixed URL, but let's assume the user knows what they are doing 
            // OR append it if it looks like a query string.
            // Simplest safe default: return the input tracking number if template is totally broken, 
            // but that's not a URL.
            // Let's just return the template string itself if missing placeholder, 
            // but maybe append query arg if it looks like a URL?
            // Let's stick to simple replacement.
            return $this->url_template;
        }

        return str_replace('{tracking_number}', urlencode($tracking_number), $this->url_template);
    }
}
