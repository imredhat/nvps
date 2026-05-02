<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->get('/', 'User::index');


$routes->get('auth', 'Auth::index');
$routes->get('auth/login', 'Auth::index');
$routes->post('auth/verify', 'Auth::verify');
$routes->get('auth/logout', 'Auth::logout');


$routes->get('/admin', 'Admin::index');
$routes->get('/admin/services', 'Admin::Services');
$routes->get('/admin/services/add', 'Admin::AddServices');

$routes->post('/admin/services/addService', 'Admin::newServices');
$routes->get('/admin/services/remove/(:any)', 'Admin::removeService/$1');

$routes->get('/admin/services/edit/(:any)', 'Admin::editService/$1');
$routes->post('/admin/services/update/(:any)', 'Admin::updateService/$1');





$routes->get('/admin/logout', 'Admin::logout');
$routes->get('/admin/accounts', 'Accounts::index');
$routes->get('/admin/accounts/add', 'Accounts::AddAccount');
$routes->post('/admin/accounts/add', 'Accounts::NewAccount');
$routes->get('/admin/accounts/remove/(:any)', 'Accounts::removeAccount/$1');


$routes->get('/admin/purchase', 'AdminPurchase::index');
$routes->get('/admin/purchase/add', 'AdminPurchase::AddPurchase');
$routes->post('/admin/purchase/add', 'AdminPurchase::newPurchase');




$routes->get('/user', 'User::index');
$routes->get('/user/logout', 'User::logout');

$routes->get('/user/purchase', 'User::purchaseList');
$routes->get('/user/purchase/add', 'User::AddPurchase');
$routes->post('/user/purchase/add', 'User::newPurchase');


$routes->get('/admin/sale', 'Admin::sale');
$routes->get('/admin/users', 'Users::index');
$routes->get('/admin/users/add', 'Users::addUser');
$routes->post('/admin/users/new', 'Users::newUser');
$routes->post('/admin/users/charge', 'Users::charge');






$routes->add('settings/services', 'Settings\Materials::labor');
$routes->add('settings/services/(:any)', 'Settings\Materials::labor/$1');
