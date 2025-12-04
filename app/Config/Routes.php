<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
// Auth Routes
$routes->get('/', 'Auth::login');
$routes->get('login', 'Auth::login');
$routes->post('login/process', 'Auth::loginProcess');
$routes->get('register', 'Auth::register');
$routes->post('register/process', 'Auth::registerProcess');
$routes->get('logout', 'Auth::logout');

// Dashboard Routes
$routes->get('dashboard', 'Dashboard::index');

// Santri Management Routes
$routes->get('santri', 'Santri::index');
$routes->get('santri/detail/(:num)', 'Santri::detail/$1');
$routes->get('santri/pdf/(:num)', 'Santri::printPdf/$1');
$routes->post('santri/add', 'Santri::add');
$routes->post('santri/edit/(:num)', 'Santri::edit/$1');
$routes->get('santri/delete/(:num)', 'Santri::delete/$1');
$routes->post('santri/jajan', 'Santri::jajan');
$routes->post('santri/topup', 'Santri::topup');

// Laporan PDF
$routes->get('laporan/pdf', 'Santri::printPdf');
