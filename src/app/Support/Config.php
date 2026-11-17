<?php

declare(strict_types=1);

namespace App\Support;

/**
 * Site configuration.
 *
 * Values come from config/config.php when that file exists (production on
 * shared hosting) and otherwise from environment variables (Docker).
 * Environment variables win when both are present.
 */
final class Config
{
    public function __construct(
        public readonly string $env,
        public readonly string $baseUrl,
        public readonly string $timezone,
        public readonly string $dbHost,
        public readonly int $dbPort,
        public readonly string $dbName,
        public readonly string $dbUser,
        public readonly string $dbPassword,
    ) {
    }

    public static function load(string $file): self
    {
        $values = is_file($file) ? (array) require $file : [];
        $db = (array) ($values['db'] ?? []);

        return new self(
            env: self::pick('APP_ENV', $values['env'] ?? null, 'production'),
            baseUrl: rtrim(self::pick('APP_URL', $values['base_url'] ?? null, ''), '/'),
            timezone: self::pick('APP_TIMEZONE', $values['timezone'] ?? null, 'Europe/Amsterdam'),
            dbHost: self::pick('DB_HOST', $db['host'] ?? null, 'localhost'),
            dbPort: (int) self::pick('DB_PORT', $db['port'] ?? null, '3306'),
            dbName: self::pick('DB_NAME', $db['name'] ?? null, ''),
            dbUser: self::pick('DB_USER', $db['user'] ?? null, ''),
            dbPassword: self::pick('DB_PASSWORD', $db['password'] ?? null, ''),
        );
    }

    public function isDev(): bool
    {
        return $this->env === 'dev';
    }

    private static function pick(string $envName, mixed $fileValue, string $default): string
    {
        $fromEnv = getenv($envName);
        if ($fromEnv !== false && $fromEnv !== '') {
            return $fromEnv;
        }

        return $fileValue !== null && $fileValue !== '' ? (string) $fileValue : $default;
    }
}
