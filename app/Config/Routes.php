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

#$routes->get('/neo4j-test', 'Neo4jTest::index');

$routes->get('/neo4j-dashboard', 'Neo4jDashboard::index');

$routes->get('/neo4j-dashboard/summary', 'Neo4jDashboard::summary');
$routes->get('/neo4j-dashboard/products', 'Neo4jDashboard::products');
$routes->get('/neo4j-dashboard/sentiments', 'Neo4jDashboard::sentiments');
$routes->get('/neo4j-dashboard/recommendations', 'Neo4jDashboard::recommendations');
$routes->get('/neo4j-dashboard/graph', 'Neo4jDashboard::graph');
$routes->get('/neo4j-dashboard/centrality', 'Neo4jDashboard::centrality');


$routes->get('/neo4j-dashboard/query-delta-1', 'Neo4jDashboard::queryDelta1');
$routes->get('/neo4j-dashboard/query-delta-2', 'Neo4jDashboard::queryDelta2');

$routes->get('/neo4j-dashboard/query-rifat-1', 'Neo4jDashboard::queryRifat1');
$routes->get('/neo4j-dashboard/query-rifat-2', 'Neo4jDashboard::queryRifat2');

$routes->get('/neo4j-dashboard/query-mayandra-1', 'Neo4jDashboard::queryMayandra1');
$routes->get('/neo4j-dashboard/query-mayandra-2', 'Neo4jDashboard::queryMayandra2');

$routes->get('/neo4j-dashboard/query-hidayah-1', 'Neo4jDashboard::queryHidayah1');
$routes->get('/neo4j-dashboard/query-hidayah-2', 'Neo4jDashboard::queryHidayah2');
