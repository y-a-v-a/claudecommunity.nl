<?php

declare(strict_types=1);

/**
 * Shared start-up for web requests and command line scripts.
 *
 * Sets up class loading, loads the configuration and returns it. There is no
 * Composer on purpose: the site has to run on plain shared hosting by simply
 * uploading the files.
 */

use App\Support\Config;

const APP_ROOT = __DIR__ . '/..';

spl_autoload_register(static function (string $class): void {
    if (!str_starts_with($class, 'App\\')) {
        return;
    }

    $file = __DIR__ . '/' . str_replace('\\', '/', substr($class, 4)) . '.php';
    if (is_file($file)) {
        require $file;
    }
});

require __DIR__ . '/Support/helpers.php';

$config = Config::load(APP_ROOT . '/config/config.php');

date_default_timezone_set($config->timezone);
mb_internal_encoding('UTF-8');

return $config;
