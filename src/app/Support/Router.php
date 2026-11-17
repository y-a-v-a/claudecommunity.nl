<?php

declare(strict_types=1);

namespace App\Support;

/**
 * Minimal GET router. Patterns use {name} placeholders that match one path
 * segment of lowercase letters, digits and dashes (the shape of our slugs).
 */
final class Router
{
    /** @var list<array{regex: string, handler: callable}> */
    private array $routes = [];

    public function get(string $pattern, callable $handler): void
    {
        $regex = preg_replace('#\{([a-z]+)\}#', '(?P<$1>[a-z0-9]+(?:-[a-z0-9]+)*)', $pattern);
        $this->routes[] = ['regex' => '#^' . $regex . '$#D', 'handler' => $handler];
    }

    /**
     * @return array{handler: callable, params: array<string, string>}|null
     */
    public function match(string $path): ?array
    {
        foreach ($this->routes as $route) {
            if (preg_match($route['regex'], $path, $matches) === 1) {
                $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);

                return ['handler' => $route['handler'], 'params' => $params];
            }
        }

        return null;
    }
}
