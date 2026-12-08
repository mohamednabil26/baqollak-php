<?php

$env = static function (string $key, mixed $default = null): mixed {
    $value = getenv($key);
    return $value === false || $value === '' ? $default : $value;
};

$config = [
    'db' => [
        'host' => $env('DB_HOST', '127.0.0.1'),
        'port' => (int) $env('DB_PORT', 3306),
        'name' => $env('DB_NAME', 'baqollak'),
        'user' => $env('DB_USER', 'root'),
        'pass' => $env('DB_PASS', ''),
        'charset' => 'utf8mb4',
        'ssl_ca' => $env('DB_SSL_CA'),
    ],
    'auto_install' => true,
    'seed_demo_data' => filter_var($env('SEED_DEMO_DATA', true), FILTER_VALIDATE_BOOL),
    'behind_proxy' => $env('VERCEL') !== null || filter_var($env('TRUST_PROXY', false), FILTER_VALIDATE_BOOL),
    'upload_dir' => dirname(__DIR__) . '/uploads',
    'upload_url' => 'uploads',
    'max_image_bytes' => 2 * 1024 * 1024,
];

$local = __DIR__ . '/config.local.php';
if (is_file($local)) {
    $config = array_replace_recursive($config, require $local);
}

return $config;
