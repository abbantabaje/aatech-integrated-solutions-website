<?php
declare(strict_types=1);

namespace App\Core;

/**
 * A small regex based router supporting {param} placeholders.
 */
final class Router
{
    /** @var array<int, array{method:string, pattern:string, handler:mixed}> */
    private array $routes = [];

    public function get(string $pattern, mixed $handler): void
    {
        $this->add('GET', $pattern, $handler);
    }

    public function post(string $pattern, mixed $handler): void
    {
        $this->add('POST', $pattern, $handler);
    }

    public function add(string $method, string $pattern, mixed $handler): void
    {
        $this->routes[] = [
            'method'  => strtoupper($method),
            'pattern' => '/' . trim($pattern, '/'),
            'handler' => $handler,
        ];
    }

    public function dispatch(string $method, string $uri): void
    {
        $method = strtoupper($method);
        $path   = '/' . trim(parse_url($uri, PHP_URL_PATH) ?? '/', '/');
        // Support sub-directory installs: honour a configurable base path.
        $base = trim((string) parse_url(APP_URL, PHP_URL_PATH), '/');
        if ($base !== '' && str_starts_with($path, '/' . $base)) {
            $path = substr($path, strlen($base) + 1) ?: '/';
        }

        foreach ($this->routes as $route) {
            $regex = preg_replace('#\{[a-zA-Z_][a-zA-Z0-9_]*\}#', '([^/]+)', $route['pattern']);
            $regex = '#^' . $regex . '$#';

            if (preg_match($regex, $path, $matches) !== 1) {
                continue;
            }

            if ($route['method'] !== $method) {
                continue;
            }

            array_shift($matches);
            $this->invoke($route['handler'], $matches);
            return;
        }

        http_response_code(404);
        echo View::render('errors/404');
    }

    private function invoke(mixed $handler, array $params): void
    {
        if (is_callable($handler) && !is_string($handler)) {
            call_user_func_array($handler, $params);
            return;
        }

        if (is_string($handler) && str_contains($handler, '@')) {
            [$class, $method] = explode('@', $handler, 2);
            $fqcn = 'App\\Controllers\\' . $class;
            if (!class_exists($fqcn)) {
                throw new \RuntimeException('Controller not found: ' . $fqcn);
            }
            $controller = new $fqcn();
            if (!method_exists($controller, $method)) {
                throw new \RuntimeException('Action not found: ' . $class . '@' . $method);
            }
            call_user_func_array([$controller, $method], $params);
            return;
        }

        throw new \RuntimeException('Invalid route handler.');
    }
}
