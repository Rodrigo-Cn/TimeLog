<?php

use Core\Router\Router;

/**
 * @var Router $router;
 */
$router = container(Router::class);

$router->get('/login', 'LoginController@index');
$router->post('/login', 'LoginController@authenticate');
$router->get('/', 'HomeController@index')->only('auth');

container()->set(Router::class, $router);