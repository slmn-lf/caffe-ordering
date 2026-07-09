<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');
$routes->match(['get', 'post'], '/login', 'Auth\Login::index');
$routes->get('/logout', 'Auth\Login::logout');

$routes->group('dashboard', ['filter' => 'auth'], static function ($routes) {
    $routes->get('/', 'Dashboard::index');
});

$routes->group('admin', ['filter' => 'auth:admin'], static function ($routes) {
    $routes->get('users', 'Admin\Users::index');
    $routes->get('users/create', 'Admin\Users::create');
    $routes->post('users', 'Admin\Users::store');
    $routes->get('users/(:num)/edit', 'Admin\Users::edit/$1');
    $routes->put('users/(:num)', 'Admin\Users::update/$1');
    $routes->delete('users/(:num)', 'Admin\Users::delete/$1');

    $routes->get('users/(:num)/permissions', 'Admin\Permissions::edit/$1');
    $routes->put('users/(:num)/permissions', 'Admin\Permissions::update/$1');
});

$routes->group('admin', ['filter' => 'auth'], static function ($routes) {
    $routes->get('categories', 'Admin\Categories::index');
    $routes->get('categories/create', 'Admin\Categories::create');
    $routes->post('categories', 'Admin\Categories::store');
    $routes->get('categories/(:num)/edit', 'Admin\Categories::edit/$1');
    $routes->put('categories/(:num)', 'Admin\Categories::update/$1');
    $routes->delete('categories/(:num)', 'Admin\Categories::delete/$1');

    $routes->get('menus', 'Admin\Menus::index');
    $routes->get('menus/create', 'Admin\Menus::create');
    $routes->post('menus', 'Admin\Menus::store');
    $routes->get('menus/(:num)/edit', 'Admin\Menus::edit/$1');
    $routes->put('menus/(:num)', 'Admin\Menus::update/$1');
    $routes->delete('menus/(:num)', 'Admin\Menus::delete/$1');

    $routes->get('option-groups', 'Admin\OptionGroups::index');
    $routes->get('option-groups/create', 'Admin\OptionGroups::create');
    $routes->post('option-groups', 'Admin\OptionGroups::store');
    $routes->get('option-groups/(:num)/edit', 'Admin\OptionGroups::edit/$1');
    $routes->put('option-groups/(:num)', 'Admin\OptionGroups::update/$1');
    $routes->delete('option-groups/(:num)', 'Admin\OptionGroups::delete/$1');

    $routes->get('areas', 'Admin\Areas::index');
    $routes->get('areas/create', 'Admin\Areas::create');
    $routes->post('areas', 'Admin\Areas::store');
    $routes->get('areas/(:num)/edit', 'Admin\Areas::edit/$1');
    $routes->put('areas/(:num)', 'Admin\Areas::update/$1');
    $routes->delete('areas/(:num)', 'Admin\Areas::delete/$1');

    $routes->get('tables', 'Admin\Tables::index');
    $routes->get('tables/create', 'Admin\Tables::create');
    $routes->post('tables', 'Admin\Tables::store');
    $routes->get('tables/(:num)/edit', 'Admin\Tables::edit/$1');
    $routes->put('tables/(:num)', 'Admin\Tables::update/$1');
    $routes->delete('tables/(:num)', 'Admin\Tables::delete/$1');
    $routes->get('tables/(:num)/qr', 'Admin\Tables::qr/$1');
    $routes->get('tables/(:num)/qr/download', 'Admin\Tables::qrDownload/$1');
});

$routes->post('order/submit', 'Order::submit');
$routes->get('order/success/(:any)', 'Order::success/$1');
$routes->get('order/(:any)', 'Order::index/$1');
