<?php
declare(strict_types=1);

use Core\Config;

return [
    'name' => Config::env('APP_NAME', 'TMVC'),
    'env' => Config::env('APP_ENV', 'local'),
    'debug' => Config::env('APP_DEBUG', false),
    'url' => Config::env('APP_URL', 'http://localhost'),
    'timezone' => Config::env('APP_TIMEZONE', 'UTC'),
    'log_path' => dirname(__DIR__) . '/storage/logs/app.log',
];
