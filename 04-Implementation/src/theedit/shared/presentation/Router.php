<?php

declare(strict_types=1);

namespace theedit\shared\presentation;

use theedit\shared\business\NotFoundException;

/** Maps "METHOD /path/{parameter}" to a UI operation. {id} matches digits only. */
final class Router
{
    /** @var list<array{method: string, pattern: string, action: \Closure}> */
    private array $routes = [];

    public function get(string $path, \Closure $action): void
    {
        $this->add('GET', $path, $action);
    }

    public function post(string $path, \Closure $action): void
    {
        $this->add('POST', $path, $action);
    }

    public function dispatch(Request $request): Response
    {
        foreach ($this->routes as $route) {
            if ($route['method'] === $request->method && preg_match($route['pattern'], $request->path, $match) === 1) {
                $parameters = array_filter($match, 'is_string', ARRAY_FILTER_USE_KEY);
                if (isset($parameters['id'])) {
                    $parameters['id'] = (int) $parameters['id'];
                }

                return ($route['action'])($request, ...array_values($parameters));
            }
        }

        throw new NotFoundException('This page does not exist.');
    }

    private function add(string $method, string $path, \Closure $action): void
    {
        $pattern = preg_replace_callback(
            '/\{(\w+)\}/',
            static fn (array $match): string => sprintf(
                '(?<%s>%s)',
                $match[1],
                $match[1] === 'id' ? '[0-9]{1,9}' : '[A-Za-z0-9._-]+',
            ),
            $path,
        );
        $this->routes[] = ['method' => $method, 'pattern' => '#^' . $pattern . '$#', 'action' => $action];
    }
}
