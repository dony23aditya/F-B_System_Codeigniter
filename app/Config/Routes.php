<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('installer', 'Installer::index');
$routes->post('installer/connect', 'Installer::connect');
$routes->get('/', 'Home::index');
