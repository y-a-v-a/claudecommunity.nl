<?php

declare(strict_types=1);

/**
 * Small global helpers for templates.
 */

/**
 * Escape a value for HTML text and attribute contexts.
 */
function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * URL of a static file in public/assets, with a version suffix so browsers
 * pick up a changed file despite long cache lifetimes.
 */
function asset(string $path): string
{
    $file = APP_ROOT . '/public/assets/' . $path;
    $version = is_file($file) ? '?v=' . dechex((int) filemtime($file)) : '';

    return '/assets/' . $path . $version;
}

/**
 * Turn any text into a lowercase slug of letters, digits and dashes.
 */
function slugify(string $text): string
{
    $slug = preg_replace('/[^a-z0-9]+/', '-', strtolower(to_ascii($text)));

    return trim((string) $slug, '-');
}

/**
 * Replace accented and other non-ASCII letters by their closest plain ones:
 * "Müller" becomes "Muller". Uses the intl extension when the server has it.
 */
function to_ascii(string $text): string
{
    if (function_exists('transliterator_transliterate')) {
        $ascii = transliterator_transliterate('Any-Latin; Latin-ASCII', $text);
        if ($ascii !== false) {
            return $ascii;
        }
    }

    $ascii = function_exists('iconv') ? @iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $text) : false;

    return $ascii === false ? (string) preg_replace('/[^\x20-\x7E]/', '', $text) : $ascii;
}

/**
 * "1 meetup" / "3 meetups".
 */
function plural(int $count, string $singular, ?string $plural = null): string
{
    return $count . ' ' . ($count === 1 ? $singular : ($plural ?? $singular . 's'));
}

/**
 * The host part of a URL without "www.", for showing links compactly.
 */
function display_url(string $url): string
{
    $host = (string) parse_url($url, PHP_URL_HOST);
    $path = rtrim((string) parse_url($url, PHP_URL_PATH), '/');

    return preg_replace('/^www\./', '', $host) . $path;
}

/**
 * Render a template from templates/partials.
 *
 * @param array<string, mixed> $data
 */
function partial(string $name, array $data = []): string
{
    return App\View\View::render('partials/' . $name, $data);
}
