<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

$routes->group('api', function ($routes) {
    $routes->get('mahasiswa', 'Api\MahasiswaController::index');
    $routes->post('mahasiswa', 'Api\MahasiswaController::store');
    $routes->get('mahasiswa/(:num)', 'Api\MahasiswaController::show/$1');
    $routes->put('mahasiswa/(:num)', 'Api\MahasiswaController::update/$1');
    $routes->delete('mahasiswa/(:num)', 'Api\MahasiswaController::delete/$1');
});
// Additional routing can be added below as needed  
$routes->get('mahasiswa-ui', 'MahasiswaUI::index');

$routes->get('mahasiswa-ui', 'MahasiswaUI::index');
$routes->get('mahasiswa-ui/create', 'MahasiswaUI::create');
$routes->post('mahasiswa-ui/store', 'MahasiswaUI::store');
$routes->get('mahasiswa-ui/edit/(:num)', 'MahasiswaUI::edit/$1');
$routes->post('mahasiswa-ui/update/(:num)', 'MahasiswaUI::update/$1');
$routes->get('mahasiswa-ui/delete/(:num)', 'MahasiswaUI::delete/$1');
    