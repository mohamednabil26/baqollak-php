<?php

$config = [
    'db' => [
        'host' => '127.0.0.1',
        'port' => 3306,
        'name' => 'baqollak',
        'user' => 'root',
        'pass' => '',
        'charset' => 'utf8mb4',
    ],
    'auto_install' => true,
    'seed_demo_data' => true,
    'upload_dir' => dirname(__DIR__) . '/uploads',
    'upload_url' => 'uploads',
    'max_image_bytes' => 2 * 1024 * 1024,
];

$local = __DIR__ . '/config.local.php';
if (is_file($local)) {
    $config = array_replace_recursive($config, require $local);
}

return $config;
