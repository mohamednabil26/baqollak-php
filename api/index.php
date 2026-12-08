<?php

declare(strict_types=1);

require dirname(__DIR__) . '/app/bootstrap.php';

use App\Core\HttpException;
use App\Core\Request;
use App\Core\Response;
use App\Core\Session;

try {
    $request = Request::capture();
    if (!str_starts_with($request->path, '/media/')) {
        Session::start();
    }
    $router = require dirname(__DIR__) . '/app/routes.php';
    $router->dispatch($request);
} catch (HttpException $e) {
    Response::json(['error' => $e->getMessage()], $e->status);
} catch (Throwable $e) {
    error_log((string) $e);
    Response::json(['error' => 'Something went wrong on the server.'], 500);
}
