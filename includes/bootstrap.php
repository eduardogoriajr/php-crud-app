<?php
declare(strict_types=1);

session_start();

// Defaults work out of the box. To override, copy config/config.example.php
// to config/config.php and change what you need.
$config = [
    'db_path'         => __DIR__ . '/../database/app.sqlite',
    'timezone'        => 'Asia/Manila',
    'upload_max_size' => 2 * 1024 * 1024, // 2 MB
];
$configFile = __DIR__ . '/../config/config.php';
if (is_file($configFile)) {
    $config = array_merge($config, require $configFile);
}
date_default_timezone_set($config['timezone']);

require __DIR__ . '/db.php';
require __DIR__ . '/helpers.php';
require __DIR__ . '/auth.php';
require __DIR__ . '/payroll.php';
