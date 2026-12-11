<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// Site public
$routes->get('/', 'Home::index');
$routes->get('villages', 'Villages::index');
$routes->get('villages/(:segment)', 'Villages::show/$1');
$routes->get('reservation', 'Reservation::index');
$routes->post('reservation/confirm', 'Reservation::confirm');
$routes->get('reservation/supprimer/(:num)', 'Reservation::supprimer/$1');
$routes->get('reservation/modifier/(:num)', 'Reservation::modifier/$1');
$routes->post('reservation/modifier/(:num)', 'Reservation::enregistrerModification/$1');
$routes->get('reservations', 'Reservation::liste');

// Authentication
$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::attemptLogin');
$routes->post('logout', 'Auth::logout');

// Administration
$routes->group('admin', ['filter' => 'adminAuth'], static function (RouteCollection $routes) {
    $routes->get('/', 'Admin\Dashboard::index');

    $routes->get('villages', 'Admin\Villages::index');
    $routes->get('villages/ajouter', 'Admin\Villages::ajouter');
    $routes->post('villages/enregistrer', 'Admin\Villages::enregistrer');
    $routes->get('villages/modifier/(:num)', 'Admin\Villages::modifier/$1');
    $routes->post('villages/modifier/(:num)', 'Admin\Villages::enregistrerModification/$1');
    $routes->post('villages/supprimer/(:num)', 'Admin\Villages::supprimer/$1');

    $routes->get('chambres', 'Admin\Chambres::index');
    $routes->get('chambres/ajouter', 'Admin\Chambres::ajouter');
    $routes->post('chambres/enregistrer', 'Admin\Chambres::enregistrer');
    $routes->get('chambres/modifier/(:num)', 'Admin\Chambres::modifier/$1');
    $routes->post('chambres/modifier/(:num)', 'Admin\Chambres::enregistrerModification/$1');
    $routes->post('chambres/supprimer/(:num)', 'Admin\Chambres::supprimer/$1');

    $routes->get('reservations', 'Admin\Reservations::index');
    $routes->post('reservations/statut/(:num)', 'Admin\Reservations::changerStatut/$1');
    $routes->post('reservations/supprimer/(:num)', 'Admin\Reservations::supprimer/$1');

    $routes->get('services', 'Admin\Services::index');
    $routes->get('services/ajouter', 'Admin\Services::ajouter');
    $routes->post('services/enregistrer', 'Admin\Services::enregistrer');
    $routes->get('services/modifier/(:num)', 'Admin\Services::modifier/$1');
    $routes->post('services/modifier/(:num)', 'Admin\Services::enregistrerModification/$1');
    $routes->post('services/supprimer/(:num)', 'Admin\Services::supprimer/$1');
});
