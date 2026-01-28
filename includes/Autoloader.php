<?php
declare(strict_types=1);

namespace WCCargoTracker;

/**
 * Class Autoloader
 * 
 * Simple PSR-4 Autoloader for the plugin.
 */
class Autoloader {
    /**
     * Register the autoloader.
     *
     * @return void
     */
    public static function register(): void {
        spl_autoload_register([__CLASS__, 'autoload']);
    }

    /**
     * Autoload a class.
     *
     * @param string $class Current class name.
     * @return void
     */
    public static function autoload(string $class): void {
        $prefix = 'WCCargoTracker\\';
        $base_dir = plugin_dir_path(__DIR__) . 'includes/';

        // strict class check
        $len = strlen($prefix);
        if (strncmp($prefix, $class, $len) !== 0) {
            return;
        }

        $relative_class = substr($class, $len);
        $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';

        if (file_exists($file)) {
            require $file;
        }
    }
}
