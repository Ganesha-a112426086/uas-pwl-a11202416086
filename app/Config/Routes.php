<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('/menu', 'Home::menu');

// Rute untuk melihat tabel daftar pesanan (Read)
$routes->get('/pesanan', 'Home::pesanan');

// Rute untuk memproses form masuk ke database (Create)
$routes->post('/pesanan/simpan', 'Home::simpan_pesanan');

// Rute Keranjang Belanja (Cart)
$routes->get('/cart', 'TransaksiController::index');
$routes->get('/cart/tambah/(:num)', 'TransaksiController::tambah/$1');
$routes->post('/cart/update', 'TransaksiController::update');
$routes->get('/cart/hapus/(:num)', 'TransaksiController::hapus/$1');
$routes->get('/cart/kosongkan', 'TransaksiController::kosongkan');
$routes->post('/cart/checkout', 'TransaksiController::checkout');
$routes->get('/tambah-menu', 'Home::tambah_menu');
$routes->post('/tambah-menu/simpan', 'Home::simpan_menu');
$routes->get('/hapus-menu/(:num)', 'Home::hapus_menu/$1');

// Rute Produk & Dompdf
$routes->get('/produk', 'ProdukController::index');
$routes->get('/produk/pdf', 'ProdukController::pdf');

// Rute Pelanggan (CRUD)
$routes->get('/pelanggan', 'PelangganController::index');
$routes->post('/pelanggan/simpan', 'PelangganController::simpan');
$routes->post('/pelanggan/update/(:num)', 'PelangganController::update/$1');
$routes->get('/pelanggan/hapus/(:num)', 'PelangganController::hapus/$1');

// Rute Autentikasi
$routes->get('/login', 'AuthController::login');
$routes->post('/login', 'AuthController::login');
$routes->get('/logout', 'AuthController::logout');