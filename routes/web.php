<?php

use Core\Router\Router;

/**
 * @var Router $router;
 */
$router = container(Router::class);

$router->get('/login', 'AuthController@index');
$router->post('/login', 'AuthController@authenticate');
$router->get('/logout', 'AuthController@logout')->only('auth');
$router->post('/clockin', 'WorkingHourController@store')->only('auth');
$router->get('/month/report', 'WorkingHourController@monthReport')->only('auth', 'is_admin');
$router->get('/manage/report', 'WorkingHourController@manageReport')->only('auth', 'is_admin');
$router->get('/users', 'UserController@index')->only('auth', 'is_admin');
$router->post('/users/store', 'UserController@store')->only('auth', 'is_admin');
$router->post('/users/update', 'UserController@update')->only('auth', 'is_admin');
$router->post('/users/delete', 'UserController@delete')->only('auth', 'is_admin');
$router->get('/', 'HomeController@index')->only('auth');

container()->set(Router::class, $router);
