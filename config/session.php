<?php
declare(strict_types=1);

use Core\Config;

return [
    'name' => Config::env('SESSION_NAME', 'tmvc_session'),
    'secure' => Config::env('SESSION_SECURE', false),
    'same_site' => Config::env('SESSION_SAME_SITE', 'Lax'),
];
