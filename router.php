<?php

if (PHP_SAPI !== 'cli-server') {
    http_response_code(404);
    exit;
}

$path = rawurldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '/');

$blocked = '#^/(app|database|tests|docs/source|node_modules)(/|$)|/\.|\.(md|sql|log|lock|ini|sh|mjs)$|^/(package\.json|router\.php)$#i';
if (preg_match($blocked, $path)) {
    http_response_code(403);
    header('Content-Type: text/plain');
    echo 'Forbidden';
    return true;
}

if (str_starts_with($path, '/uploads/') && preg_match('/\.(php|phtml|phar)$/i', $path)) {
    http_response_code(403);
    return true;
}

header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('Referrer-Policy: strict-origin-when-cross-origin');
if (!str_starts_with($path, '/api/')) {
    header("Content-Security-Policy: default-src 'self'; script-src 'self'; style-src 'self' 'unsafe-inline' https://fonts.googleapis.com; font-src 'self' https://fonts.gstatic.com; img-src 'self' data: blob:; connect-src 'self'; manifest-src 'self'; worker-src 'self'; base-uri 'self'; form-action 'self'; frame-ancestors 'none'");
}
if (str_ends_with($path, '.webmanifest')) {
    header('Content-Type: application/manifest+json');
    readfile(__DIR__ . $path);
    return true;
}

return false;
