<?php

declare(strict_types=1);

namespace App\Core;

final class Router
{
    private array $routes = [];

    public function get(string $pattern, array $handler): self
    {
        return $this->add('GET', $pattern, $handler);
    }

    public function post(string $pattern, array $handler): self
    {
        return $this->add('POST', $pattern, $handler);
    }

    private function add(string $method, string $pattern, array $handler): self
    {
        $regex = '#^' . preg_replace('#\{(\w+)\}#', '(?P<$1>\d+)', $pattern) . '$#';
        $this->routes[] = [$method, $regex, $handler];
        return $this;
    }

    public function dispatch(Request $request): void
    {
        $pathMatched = false;
        foreach ($this->routes as [$method, $regex, [$class, $action]]) {
            if (!preg_match($regex, $request->path, $matches)) {
                continue;
            }
            $pathMatched = true;
            if ($method !== $request->method) {
                continue;
            }
            if ($method !== 'GET' && !Session::checkCsrf($request->csrfToken())) {
                throw HttpException::forbidden('Your session expired. Refresh the page and try again.');
            }
            $params = array_map('intval', array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY));
            $controller = new $class();
            Response::json($controller->$action($request, ...array_values($params)) ?? ['ok' => true], 200, $method === 'GET');
            return;
        }
        throw $pathMatched ? new HttpException(405, 'Method not allowed') : HttpException::notFound('Unknown endpoint');
    }
}
