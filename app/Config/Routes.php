<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');

// Área administrativa — somente admin
$routes->group('admin', ['filter' => 'session'], static function ($routes): void {
    // Dashboard
    $routes->get('dashboard', '\App\Controllers\AdminController::dashboard');
    $routes->get('historico', '\App\Controllers\AdminController::historicalMovements', ['as' => 'admin_historical']);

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

    // Prospecção antifraude
    $routes->get('prospecting',                  '\App\Controllers\Admin\ProspectingController::index',  ['as' => 'admin_prospecting']);
    $routes->get('prospecting/nova',             '\App\Controllers\Admin\ProspectingController::create', ['as' => 'admin_prospecting_create']);
    $routes->post('prospecting/nova',            '\App\Controllers\Admin\ProspectingController::store',  ['as' => 'admin_prospecting_store']);
    $routes->get('prospecting/(:num)',            '\App\Controllers\Admin\ProspectingController::show/$1',   ['as' => 'admin_prospecting_show']);
    $routes->get('prospecting/(:num)/revisar',   '\App\Controllers\Admin\ProspectingController::review/$1', ['as' => 'admin_prospecting_review']);
    $routes->post('prospecting/(:num)/revisar',  '\App\Controllers\Admin\ProspectingController::decide/$1', ['as' => 'admin_prospecting_decide']);

    // LGPD - ROPA
    $routes->get('ropa',        '\App\Controllers\Admin\RopaController::index',  ['as' => 'admin_ropa']);
    $routes->get('ropa/export', '\App\Controllers\Admin\RopaController::export', ['as' => 'admin_ropa_export']);

    // Consulta RFB (Receita Federal)
    $routes->get('busca',                  '\App\Controllers\Admin\SearchController::index',  ['as' => 'admin_search']);
    $routes->get('busca/empresa/(:segment)', '\App\Controllers\Admin\SearchController::show/$1', ['as' => 'admin_search_show']);


});

// Portal operacional — acom e gerente_conta
$routes->get('carteira', 'CarteiraController::index', ['filter' => 'session']);
$routes->post('carteira/status', 'CarteiraController::updateStatus', ['filter' => 'session', 'as' => 'carteira_update_status']);

// Override das rotas de login — registrado ANTES do Shield (CI4 usa first-match).
// Suporta switch LDAP_ENABLED via .env sem alterar código.
$routes->get('login', '\App\Controllers\Auth\LoginController::loginView');
$routes->post('login', '\App\Controllers\Auth\LoginController::loginAction');
$routes->get('logout', '\App\Controllers\Auth\LoginController::logoutAction');

// Demais rotas do Shield (register desabilitado em Auth.php)
service('auth')->routes($routes);
