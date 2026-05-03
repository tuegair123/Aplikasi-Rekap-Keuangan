<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Keuangan::index');
$routes->get('/keuangan', 'Keuangan::index');
$routes->post('/keuangan/simpan', 'Keuangan::simpan');
$routes->get('keuangan/analisisAI', 'Keuangan::analisisAI');