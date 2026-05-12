<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Comments::index');
$routes->get('comments', 'Comments::index');
$routes->get('comments/(:num)', 'Comments::show/$1');
$routes->post('comments', 'Comments::create');
$routes->delete('comments/(:num)', 'Comments::delete/$1');
