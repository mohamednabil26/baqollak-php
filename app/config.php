<?php

$env = static function (string|array $keys, mixed $default = null): mixed {
    foreach ((array) $keys as $key) {
        $value = getenv($key);
        if ($value !== false && $value !== '') {
            return $value;
        }
    }
    return $default;
};

$url = $env(['DATABASE_URL', 'MYSQL_URL']);
$parts = is_string($url) ? parse_url($url) : false;
if (is_array($parts) && isset($parts['host'])) {
    foreach (
        [
            'DB_HOST' => $parts['host'],
            'DB_PORT' => $parts['port'] ?? 3306,
            'DB_NAME' => ltrim($parts['path'] ?? '', '/'),
            'DB_USER' => rawurldecode($parts['user'] ?? ''),
            'DB_PASS' => rawurldecode($parts['pass'] ?? ''),
        ] as $key => $value
    ) {
        if ($env($key) === null && $value !== '') {
            putenv($key . '=' . $value);
        }
    }
    if ($env('DB_SSL') === null && (str_contains($parts['query'] ?? '', 'ssl') || str_contains($parts['host'], 'tidbcloud.com'))) {
        putenv('DB_SSL=true');
    }
}

$config = [
    'db' => [
        'host' => $env(['DB_HOST', 'TIDB_HOST'], '127.0.0.1'),
        'port' => (int) $env(['DB_PORT', 'TIDB_PORT'], 3306),
        'name' => $env(['DB_NAME', 'TIDB_DATABASE'], 'baqollak'),
        'user' => $env(['DB_USER', 'TIDB_USER'], 'root'),
        'pass' => $env(['DB_PASS', 'TIDB_PASSWORD'], ''),
        'charset' => 'utf8mb4',
        'ssl_ca' => $env('DB_SSL_CA'),
        'ssl' => filter_var($env('DB_SSL', $env('TIDB_HOST') !== null), FILTER_VALIDATE_BOOL),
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
