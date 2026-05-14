<?php
declare(strict_types=1);

use Core\Router;

$router = new Router();

$router->get('/', 'Home@index', 'home');
$router->get('/api/health', 'Api@health', 'api.health');
$router->post('/api/echo', 'Api@echoData', 'api.echo');

return $router;
