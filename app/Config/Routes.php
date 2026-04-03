<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->options('(:any)', function () {
    return response()->setStatusCode(200);
});

$routes->get('/', 'Home::index');

// https://codeigniter.com/user_guide/incoming/restful.html#id9 reference

$routes->get('/users', 'Api\UserController::index');
$routes->get('users/(:num)', 'Api\UserController::show/$1');
$routes->post('/users', 'Api\UserController::create');
$routes->post('users/update/(:num)', 'Api\UserController::update/$1');
$routes->get('/users/delete/(:num)', 'Api\UserController::delete/$1');


// ================= TASK ROUTES =================

$routes->get('/tasks', 'Api\TasksController::index');
$routes->get('tasks/(:num)', 'Api\TasksController::show/$1');
$routes->post('/tasks', 'Api\TasksController::create');
$routes->post('/tasks/update/(:num)', 'Api\TasksController::update/$1');
$routes->get('/tasks/delete/(:num)', 'Api\TasksController::delete/$1');