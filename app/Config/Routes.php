<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('_app/health', static function () {
    return service('response')->setStatusCode(200)->setJSON(['status' => 'ok']);
});
$routes->get('login', 'Auth::index');
$routes->post('login', 'Auth::login');
$routes->post('logout', 'Auth::logout');
$routes->get('pos', 'Pos::index');
$routes->post('pos/order', 'Pos::createOrder');
$routes->post('pos/pay', 'Pos::pay');
$routes->get('company', 'CompanyManagement::index');
$routes->get('company/logo', 'CompanyManagement::logo');
$routes->post('company/save', 'CompanyManagement::save');
$routes->get('outlets', 'OutletManagement::index');
$routes->get('outlets/new', 'OutletManagement::create');
$routes->get('outlets/(:num)', 'OutletManagement::edit/$1');
$routes->post('outlets/save', 'OutletManagement::save');
$routes->get('installer', 'Installer::index');
$routes->post('installer/connect', 'Installer::connect');
$routes->get('/', 'Home::index');
