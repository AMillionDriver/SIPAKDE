<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

$routes->get('/', 'Dashboard::index');
$routes->get('dashboard', 'Dashboard::index');
$routes->group('nagari', function ($routes) {

    $routes->get('/', 'Nagari::index');

    $routes->get('create', 'Nagari::create');
    $routes->post('store', 'Nagari::store');
    $routes->get('create', 'User::create');
    $routes->post('store', 'User::store');

    $routes->get('edit/(:num)', 'Nagari::edit/$1');
    $routes->post('update/(:num)', 'Nagari::update/$1');
    $routes->get('delete/(:num)', 'Nagari::delete/$1');
});
    

$routes->group('rekap-penduduk', function ($routes) {

    $routes->get('/', 'RekapPenduduk::index');

    $routes->get('create', 'RekapPenduduk::create');
    $routes->post('store', 'RekapPenduduk::store');

    $routes->get('edit/(:num)', 'RekapPenduduk::edit/$1');
    $routes->post('update/(:num)', 'RekapPenduduk::update/$1');

    $routes->get('delete/(:num)', 'RekapPenduduk::delete/$1');
    $routes->get('print', 'RekapPenduduk::print');
    
});

$routes->group('user', function ($routes) {

    $routes->get('/', 'User::index');

    $routes->get('create', 'User::create');
    $routes->post('store', 'User::store');

    $routes->get('edit/(:num)', 'User::edit/$1');
    $routes->post('update/(:num)', 'User::update/$1');

    $routes->get('delete/(:num)', 'User::delete/$1');
    $routes->get('print', 'User::print');
    
});
    