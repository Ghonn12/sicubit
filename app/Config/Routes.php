<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->get('/', 'Dashboard::index');
$routes->get('/laktasi/cek', 'Laktasi::cek');
$routes->get('/edukasi/video', 'Edukasi::video');
$routes->get('/login', 'Auth::login');
$routes->get('/register', 'Auth::register');
$routes->get('/riwayat', 'Riwayat::index');
$routes->get('/statistik', 'Statistik::index');
$routes->get('/chat', 'Chat::index');
$routes->get('/profil', 'Profil::index');