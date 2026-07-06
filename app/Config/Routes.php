<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');

// Área administrativa — somente admin
$routes->group('admin', ['filter' => 'session'], static function ($routes): void {
    // Dashboard
    $routes->get('dashboard', '\App\Controllers\AdminController::dashboard');

    // Vendedores (CRUD)
    $routes->get('vendors', '\App\Controllers\Admin\VendorsController::index');
    $routes->get('vendors/novo', '\App\Controllers\Admin\VendorsController::create');
    $routes->post('vendors/novo', '\App\Controllers\Admin\VendorsController::store');
    $routes->get('vendors/(:num)/editar', '\App\Controllers\Admin\VendorsController::edit/$1');
    $routes->post('vendors/(:num)/editar', '\App\Controllers\Admin\VendorsController::update/$1');
    $routes->post('vendors/(:num)/desativar', '\App\Controllers\Admin\VendorsController::deactivate/$1');

    // Distribuição de carteira
    $routes->get('distribuicao', '\App\Controllers\Admin\DistributionController::index');
    $routes->post('distribuicao/executar', '\App\Controllers\Admin\DistributionController::distribute');
    $routes->post('distribuicao/reatribuir', '\App\Controllers\Admin\DistributionController::reassign');
});

// Portal operacional — acom e gerente_conta
$routes->get('carteira', 'CarteiraController::index', ['filter' => 'session']);

// Override das rotas de login — registrado ANTES do Shield (CI4 usa first-match).
// Suporta switch LDAP_ENABLED via .env sem alterar código.
$routes->get('login', '\App\Controllers\Auth\LoginController::loginView');
$routes->post('login', '\App\Controllers\Auth\LoginController::loginAction');

// Demais rotas do Shield (register desabilitado em Auth.php)
service('auth')->routes($routes);
