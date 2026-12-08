<?php

declare(strict_types=1);

namespace App\Core;

final class Request
{
    private function __construct(
        public readonly string $method,
        public readonly string $path,
        private readonly array $body,
        private readonly array $query,
        private readonly ?string $csrf,
    ) {
    }

    public static function capture(): self
    {
        $path = $_GET['r'] ?? ($_SERVER['PATH_INFO'] ?? '/');
        $path = '/' . trim((string) $path, '/');
        $raw = file_get_contents('php://input') ?: '';
        $body = [];
        if ($raw !== '' && str_contains($_SERVER['CONTENT_TYPE'] ?? '', 'application/json')) {
            $decoded = json_decode($raw, true);
            if (!is_array($decoded)) {
                throw HttpException::badRequest('Invalid JSON body.');
            }
            $body = $decoded;
        } else {
            $body = $_POST;
        }
        $query = $_GET;
        unset($query['r']);
        return new self(
            strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET'),
            $path,
            $body,
            $query,
            $_SERVER['HTTP_X_CSRF_TOKEN'] ?? null,
        );
    }

    public function input(string $key, mixed $default = null): mixed
    {
        return $this->body[$key] ?? $default;
    }

    public function has(string $key): bool
    {
        return array_key_exists($key, $this->body);
    }

    public function string(string $key, string $default = ''): string
    {
        $value = $this->input($key, $default);
        return is_scalar($value) ? trim((string) $value) : $default;
    }

    public function query(string $key, mixed $default = null): mixed
    {
        return $this->query[$key] ?? $default;
    }

    public function csrfToken(): ?string
    {
        return $this->csrf;
    }
}
