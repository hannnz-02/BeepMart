<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');
$routes->get('/products', 'Product::index');
$routes->get('/products/detail/(:segment)', 'Product::detail/$1');

$routes->get('/recommendations', 'Product::recommendations');

$routes->get('/preferences', 'Product::preferences');

$routes->get('/profile', 'Product::profile');

$routes->get('/onboarding', 'Product::onboarding');
$routes->post('/onboarding/save', 'Product::savePreferences');

$routes->get('/login', 'Auth::login');
$routes->get('/register', 'Auth::register');