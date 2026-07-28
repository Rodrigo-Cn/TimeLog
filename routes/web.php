<?php

use Core\Router\Router;

/**
 * @var Router $router;
 */
$router = container(Router::class);

$router->get('/login', 'AuthController@index');
$router->post('/login', 'AuthController@authenticate');
$router->get('/logout', 'AuthController@logout')->only('auth');
$router->get('/', 'HomeController@index')->only('auth');

container()->set(Router::class, $router);