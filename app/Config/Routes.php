<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Default route
$routes->get('/', 'Dashboard::index');

// Konsumen CRUD
$routes->get('konsumen', 'Konsumen::index');
$routes->get('konsumen/create', 'Konsumen::create');
$routes->post('konsumen/store', 'Konsumen::store');
$routes->get('konsumen/edit/(:num)', 'Konsumen::edit/$1');
$routes->post('konsumen/update/(:num)', 'Konsumen::update/$1');
$routes->get('konsumen/delete/(:num)', 'Konsumen::delete/$1');

// Barang CRUD
$routes->get('barang', 'Barang::index');
$routes->get('barang/create', 'Barang::create');
$routes->post('barang/store', 'Barang::store');
$routes->get('barang/edit/(:num)', 'Barang::edit/$1');
$routes->post('barang/update/(:num)', 'Barang::update/$1');
$routes->get('barang/delete/(:num)', 'Barang::delete/$1');

// Transaksi CRUD
$routes->get('transaksi', 'Transaksi::index');
$routes->get('transaksi/create', 'Transaksi::create');
$routes->post('transaksi/store', 'Transaksi::store');
$routes->get('transaksi/edit/(:num)', 'Transaksi::edit/$1');
$routes->post('transaksi/update/(:num)', 'Transaksi::update/$1');
$routes->get('transaksi/delete/(:num)', 'Transaksi::delete/$1');
