<?php

/**
 * Production configuration.
 *
 * Copy this file to config.php (same directory) on the server and fill in the
 * values from the hosting control panel. config.php is git-ignored and must
 * never be committed. It is not needed for local development with Docker,
 * where the same settings arrive as environment variables.
 */

return [
    // 'production' hides error details; 'dev' shows them.
    'env' => 'production',

    // Public address of the site, without a trailing slash.
    'base_url' => 'https://claudecommunity.nl',

    'timezone' => 'Europe/Amsterdam',

    'db' => [
        'host' => 'localhost',
        'port' => 3306,
        'name' => '',
        'user' => '',
        'password' => '',
    ],
];
