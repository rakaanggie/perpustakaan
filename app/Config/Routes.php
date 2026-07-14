<?php

use App\Models\BukuModel;
use CodeIgniter\Exceptions\PageNotFoundException;

/**
 * @var RouteCollection $routes
 */

$routes->get('/', 'Buku::index');

$routes->get('/buku', 'Buku::index');

$routes->get('/buku/tambah', 'Buku::create');

$routes->post('/buku/simpan', 'Buku::store');

$routes->get('/buku/edit/(:segment)', 'Buku::edit/$1');

$routes->post('/buku/update/(:segment)', 'Buku::update/$1');

$routes->post('/buku/hapus/(:segment)', 'Buku::delete/$1');