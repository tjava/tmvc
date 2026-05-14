<?php
declare(strict_types=1);

require dirname(__DIR__) . '/vendor/autoload.php';

$app = new Core\Application(dirname(__DIR__));
$app->boot();

$router = require dirname(__DIR__) . '/config/routes.php';

$app->run($router);
