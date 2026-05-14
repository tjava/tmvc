<?php
declare(strict_types=1);

namespace Core;

use RuntimeException;

class Router
{
    /**
     * @var array<int, array{methods: array<int, string>, pattern: string, handler: callable|string, name: string|null}>
     */
    private array $routes = [];

    private ?array $matchedRoute = null;

    public function get(string $pattern, callable|string $handler, ?string $name = null): self
    {
        return $this->add(['GET'], $pattern, $handler, $name);
    }

    public function post(string $pattern, callable|string $handler, ?string $name = null): self
    {
        return $this->add(['POST'], $pattern, $handler, $name);
    }

    public function put(string $pattern, callable|string $handler, ?string $name = null): self
    {
        return $this->add(['PUT'], $pattern, $handler, $name);
    }

    public function patch(string $pattern, callable|string $handler, ?string $name = null): self
    {
        return $this->add(['PATCH'], $pattern, $handler, $name);
    }

    public function delete(string $pattern, callable|string $handler, ?string $name = null): self
    {
        return $this->add(['DELETE'], $pattern, $handler, $name);
    }

    /**
     * @param array<int, string> $methods
     */
    public function match(array $methods, string $pattern, callable|string $handler, ?string $name = null): self
    {
        return $this->add($methods, $pattern, $handler, $name);
    }

    public function any(string $pattern, callable|string $handler, ?string $name = null): self
    {
        return $this->add(['GET', 'POST', 'PUT', 'PATCH', 'DELETE', 'OPTIONS'], $pattern, $handler, $name);
    }

    /**
     * @param array<int, string> $methods
     */
    public function add(array $methods, string $pattern, callable|string $handler, ?string $name = null): self
    {
        $pattern = '/' . trim($pattern, '/');
        if ($pattern === '/') {
            $pattern = '/';
        }

        $this->routes[] = [
            'methods' => array_map('strtoupper', $methods),
            'pattern' => $pattern,
            'handler' => $handler,
            'name' => $name,
        ];

        return $this;
    }

    public function dispatch(Request $request): Response
    {
        foreach ($this->routes as $route) {
            if (! in_array($request->method(), $route['methods'], true)) {
                continue;
            }

            $params = $this->matchPattern($route['pattern'], $request->path());
            if ($params === null) {
                continue;
            }

            $this->matchedRoute = $route;

            return $this->executeHandler($route['handler'], $request, $params);
        }

        if ($request->expectsJson()) {
            return Response::json([
                'message' => 'Not found',
            ], 404);
        }

        return Response::html(View::render('errors/404.html'), 404);
    }

    public function currentRouteName(): ?string
    {
        return $this->matchedRoute['name'] ?? null;
    }

    /**
     * @return array<int, array{methods: array<int, string>, pattern: string, handler: callable|string, name: string|null}>
     */
    public function routes(): array
    {
        return $this->routes;
    }

    /**
     * @return array<string, string>|null
     */
    private function matchPattern(string $pattern, string $path): ?array
    {
        $regex = preg_replace_callback('/\{([a-zA-Z_][a-zA-Z0-9_]*)(?::([^}]+))?}/', function (array $matches): string {
            $name = $matches[1];
            $constraint = $matches[2] ?? '[^/]+';

            return sprintf('(?P<%s>%s)', $name, $constraint);
        }, $pattern);

        if ($regex === null) {
            return null;
        }

        $regex = '#^' . $regex . '$#';
        if (! preg_match($regex, $path, $matches)) {
            return null;
        }

        $params = [];
        foreach ($matches as $key => $value) {
            if (is_string($key)) {
                $params[$key] = $value;
            }
        }

        return $params;
    }

    /**
     * @param array<string, string> $params
     */
    private function executeHandler(callable|string $handler, Request $request, array $params): Response
    {
        if (is_callable($handler)) {
            return Response::normalize($handler($request, $params));
        }

        [$controller, $method] = $this->parseHandler($handler);

        if (! class_exists($controller)) {
            throw new RuntimeException("Controller class {$controller} not found");
        }

        $controllerObject = new $controller($request, $params);
        if (! method_exists($controllerObject, $method)) {
            throw new RuntimeException("Method {$method} not found in controller {$controller}");
        }

        return Response::normalize($controllerObject->{$method}(...array_values($params)));
    }

    /**
     * @return array{0: class-string, 1: string}
     */
    private function parseHandler(string $handler): array
    {
        if (str_contains($handler, '@')) {
            [$controller, $method] = explode('@', $handler, 2);
        } elseif (str_contains($handler, '::')) {
            [$controller, $method] = explode('::', $handler, 2);
        } else {
            throw new RuntimeException("Route handler {$handler} must use Controller@method or Controller::method syntax");
        }

        if (! str_contains($controller, '\\')) {
            $controller = 'App\\Controllers\\' . $controller;
        }

        return [$controller, $method];
    }
}
