<?php
declare(strict_types=1);

use Core\Config;

return [
    'default' => Config::env('DB_CONNECTION', 'mysql'),

    'connections' => [
        'mysql' => [
            'driver' => 'mysql',
            'host' => Config::env('DB_HOST', '127.0.0.1'),
            'port' => Config::env('DB_PORT', '3306'),
            'database' => Config::env('DB_DATABASE', 'tmvc'),
            'username' => Config::env('DB_USERNAME', 'root'),
            'password' => Config::env('DB_PASSWORD', ''),
            'charset' => 'utf8mb4',
            'options' => [
                \PDO::ATTR_EMULATE_PREPARES => false,
            ],
        ],

        'pgsql' => [
            'driver' => 'pgsql',
            'host' => Config::env('DB_HOST', '127.0.0.1'),
            'port' => Config::env('DB_PORT', '5432'),
            'database' => Config::env('DB_DATABASE', 'tmvc'),
            'username' => Config::env('DB_USERNAME', 'tmvc'),
            'password' => Config::env('DB_PASSWORD', ''),
            'options' => [],
        ],

        'sqlite' => [
            'driver' => 'sqlite',
            'database' => Config::env('DB_DATABASE', dirname(__DIR__) . '/storage/database.sqlite'),
            'options' => [],
        ],
    ],
];
