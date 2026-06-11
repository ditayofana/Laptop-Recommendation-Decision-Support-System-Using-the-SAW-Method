<?php

use CodeIgniter\Router\RouteCollection;



/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('/Home/callviewjenisusaha', 'Home::callviewjenisusaha');
$routes->get('/Home/callviewdataumkm', 'Home::callviewdataumkm');
$routes->get('/Home/callviewdatakriteria', 'Home::callviewdatakriteria');
$routes->get('/Home/callviewdatabobot', 'Home::callviewdatabobot');
$routes->get('/Home/callviewhitung', 'Home::callviewhitung');
$routes->get('/Home/callviewnormalisasi', 'Home::callviewnormalisasi');
$routes->get('/Home/callviewranking', 'Home::callviewranking');
$routes->get('/Home/callviewkeputusan', 'Home::callviewkeputusan');
$routes->get('/home/formtambah', 'Home::formtambah');
$routes->post('/home/simpan', 'Home::simpan'); // Route untuk menyimpan data
$routes->get('/home/ubahdataumkm/(:num)', 'Home::ubahdataumkm/$1');
$routes->post('/home/update/(:num)', 'Home::update/$1');

$routes->get('/home/callviewdataumkm', 'Home::callviewdataumkm');
$routes->get('/home/formtambah', 'Home::formtambah');
$routes->post('/home/simpan', 'Home::simpan');  // To handle form submission

$routes->get('/Home/callviewranking', 'Home::callviewranking');
$routes->get('perankingan', 'Home::callviewranking');
