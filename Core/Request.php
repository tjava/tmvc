<?php
declare(strict_types=1);

namespace Core;

class Request
{
    /**
     * @param array<string, mixed> $server
     * @param array<string, mixed> $query
     * @param array<string, mixed> $post
     * @param array<string, mixed> $cookies
     * @param array<string, mixed> $files
     */
    public function __construct(
        private array $server,
        private array $query,
        private array $post,
        private array $cookies,
        private array $files,
        private string $body,
    ) {
    }

    public static function capture(): self
    {
        return new self($_SERVER, $_GET, $_POST, $_COOKIE, $_FILES, file_get_contents('php://input') ?: '');
    }

    public function method(): string
    {
        $method = strtoupper((string) ($this->server['REQUEST_METHOD'] ?? 'GET'));

        if ($method === 'POST' && isset($this->post['_method'])) {
            return strtoupper((string) $this->post['_method']);
        }

        return $method;
    }

    public function path(): string
    {
        $uri = (string) ($this->server['REQUEST_URI'] ?? '/');
        $path = parse_url($uri, PHP_URL_PATH);

        return '/' . trim((string) $path, '/');
    }

    public function fullUrl(): string
    {
        $scheme = $this->isSecure() ? 'https' : 'http';
        $host = (string) ($this->server['HTTP_HOST'] ?? 'localhost');

        return $scheme . '://' . $host . (string) ($this->server['REQUEST_URI'] ?? '/');
    }

    public function isSecure(): bool
    {
        return (! empty($this->server['HTTPS']) && $this->server['HTTPS'] !== 'off')
            || (($this->server['SERVER_PORT'] ?? null) === '443');
    }

    public function header(string $name, ?string $default = null): ?string
    {
        $key = 'HTTP_' . strtoupper(str_replace('-', '_', $name));

        return isset($this->server[$key]) ? (string) $this->server[$key] : $default;
    }

    public function expectsJson(): bool
    {
        $accept = $this->header('Accept', '');

        return str_contains((string) $accept, 'application/json') || str_starts_with($this->path(), '/api/');
    }

    public function input(string $key, mixed $default = null): mixed
    {
        return $this->data()[$key] ?? $default;
    }

    /**
     * @return array<string, mixed>
     */
    public function data(): array
    {
        if ($this->isJson()) {
            $decoded = json_decode($this->body, true);

            return is_array($decoded) ? $decoded : [];
        }

        return $this->post;
    }

    /**
     * @return array<string, mixed>
     */
    public function query(): array
    {
        return $this->query;
    }

    public function queryParam(string $key, mixed $default = null): mixed
    {
        return $this->query[$key] ?? $default;
    }

    /**
     * @return array<string, mixed>
     */
    public function cookies(): array
    {
        return $this->cookies;
    }

    /**
     * @return array<string, mixed>
     */
    public function files(): array
    {
        return $this->files;
    }

    public function body(): string
    {
        return $this->body;
    }

    public function isJson(): bool
    {
        return str_contains((string) $this->header('Content-Type', ''), 'application/json');
    }
}
