<?php
declare(strict_types=1);

use Core\Config;

return [
    'path' => dirname(__DIR__) . '/App/Views',
    'cache' => Config::env('VIEW_CACHE', false) ? dirname(__DIR__) . '/storage/cache/views' : false,
];
