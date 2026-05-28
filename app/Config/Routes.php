<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Informacija::index');

$routes->get('/informacija', 'Informacija::index');

$routes->get('/studentai', 'Studentai::index');
$routes->match(['get', 'post'], '/studentai/prideti', 'Studentai::prideti');
$routes->match(['get', 'post'], '/studentai/redaguoti/(:num)', 'Studentai::redaguoti/$1');
$routes->get('/studentai/istrinti/(:num)', 'Studentai::istrinti/$1');

$routes->get('/destytojai', 'Destytojai::index');
$routes->match(['get', 'post'], '/destytojai/prideti', 'Destytojai::prideti');
$routes->match(['get', 'post'], '/destytojai/redaguoti/(:num)', 'Destytojai::redaguoti/$1');
$routes->get('/destytojai/istrinti/(:num)', 'Destytojai::istrinti/$1');

$routes->get('/paskaitos', 'Paskaitos::index');
$routes->match(['get', 'post'], '/paskaitos/prideti', 'Paskaitos::prideti');
$routes->match(['get', 'post'], '/paskaitos/redaguoti/(:num)', 'Paskaitos::redaguoti/$1');
$routes->get('/paskaitos/istrinti/(:num)', 'Paskaitos::istrinti/$1');

$routes->get('/registracija', 'Registracija::index');
$routes->match(['get', 'post'], '/registracija/prideti', 'Registracija::prideti');
$routes->match(['get', 'post'], '/registracija/redaguoti/(:num)', 'Registracija::redaguoti/$1');
$routes->get('/registracija/istrinti/(:num)', 'Registracija::istrinti/$1');