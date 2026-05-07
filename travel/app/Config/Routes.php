<?php

use CodeIgniter\Router\RouteCollection;

/**
 * -------------------------------------------------------------------
 * ROUTING CONFIGURATION - SISMUL CRUD Gallery
 * File: app/Config/Routes.php
 * -------------------------------------------------------------------
 * Ganti isi default Routes.php dengan kode di bawah ini seluruhnya.
 * -------------------------------------------------------------------
 */

/**
 * @var RouteCollection $routes
 */
$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('Gallery');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->set404Override();
$routes->setAutoRoute(false);

// ---------------------------------------------------------------
// GALLERY ROUTES (CRUD)
// ---------------------------------------------------------------

// READ  - Halaman utama / daftar semua foto
$routes->get('/', 'Gallery::index');
$routes->get('gallery', 'Gallery::index');

// CREATE - Tampilkan form tambah foto
$routes->get('gallery/create', 'Gallery::create');

// STORE  - Proses simpan data foto baru (POST)
$routes->post('gallery/store', 'Gallery::store');

// SHOW   - Tampilkan detail destinasi berdasarkan ID
$routes->get('gallery/show/(:num)', 'Gallery::show/$1');

// EDIT   - Tampilkan form edit foto berdasarkan ID
$routes->get('gallery/edit/(:num)', 'Gallery::edit/$1');

// UPDATE - Proses update data foto (POST)
$routes->post('gallery/update/(:num)', 'Gallery::update/$1');

// DELETE - Proses hapus data foto + file fisik (GET dengan konfirmasi JS)
$routes->get('gallery/delete/(:num)', 'Gallery::delete/$1');
