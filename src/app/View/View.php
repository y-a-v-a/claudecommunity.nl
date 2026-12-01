<?php

declare(strict_types=1);

namespace App\View;

use App\Support\Config;
use App\Support\Response;

/**
 * Renders the plain PHP templates in /templates.
 */
final class View
{
    private static string $directory = APP_ROOT . '/templates';

    public function __construct(private readonly Config $config)
    {
    }

    /**
     * Render a template to a string. Each key of $data becomes a variable.
     *
     * @param array<string, mixed> $data
     */
    public static function render(string $template, array $data = []): string
    {
        $file = self::$directory . '/' . $template . '.php';

        return (static function () use ($file, $data): string {
            extract($data, EXTR_SKIP);
            ob_start();
            try {
                require $file;
            } catch (\Throwable $exception) {
                ob_end_clean();
                throw $exception;
            }

            return (string) ob_get_clean();
        })();
    }

    /**
     * Render a template inside the site layout.
     *
     * @param array<string, mixed> $data
     * @param array{title?: string, description?: string, nav?: string, path?: string, image?: string, jsonLd?: array<string, mixed>} $page
     */
    public function page(string $template, array $data = [], array $page = [], int $status = 200): Response
    {
        $html = self::render('layout', [
            'content' => self::render($template, $data),
            'title' => $page['title'] ?? null,
            'description' => $page['description']
                ?? 'The Dutch Claude Community: meetups, talks and good company for everyone who builds, works or tinkers with Claude.',
            'nav' => $page['nav'] ?? '',
            'path' => isset($page['path']) ? (string) strtok($page['path'], '?') : null,
            'canonical' => isset($page['path']) ? $this->absoluteUrl($page['path']) : null,
            'image' => $this->absoluteUrl($page['image'] ?? '/assets/img/social-card.png'),
            'jsonLd' => $page['jsonLd'] ?? null,
            'isDev' => $this->config->isDev(),
        ]);

        return new Response($html, $status);
    }

    /**
     * Full URL for a path on this site, for feeds and sharing metadata.
     */
    public function absoluteUrl(string $path): string
    {
        if (preg_match('#^https?://#i', $path) === 1) {
            return $path;
        }

        $base = $this->config->baseUrl;
        if ($base === '') {
            $https = ($_SERVER['HTTPS'] ?? '') === 'on' || ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https';
            $host = preg_replace('/[^A-Za-z0-9.:\-]/', '', (string) ($_SERVER['HTTP_HOST'] ?? 'localhost'));
            $base = ($https ? 'https' : 'http') . '://' . $host;
        }

        return $base . '/' . ltrim($path, '/');
    }
}
