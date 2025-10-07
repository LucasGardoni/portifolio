<?php

use CodeIgniter\Router\RouteCollection;

$routes->get('/', 'PortifolioController::index');
$routes->get('projeto/(:segment)', 'PortifolioController::detalhes/$1');
$routes->get('midia/projetos/(:any)', 'MidiaController::projeto/$1');


$routes->get('login', 'AuthController::login');
$routes->post('login', 'AuthController::autenticar');
$routes->get('logout', 'AuthController::logout');
$routes->get('registrar', 'AuthController::registrar');
$routes->post('registrar', 'AuthController::salvarRegistro');



$routes->group('admin', static function(RouteCollection $routes) {

    $routes->get('/', 'Admin\DashboardController::index');



    // categorias
    $routes->get('categorias', 'Admin\CategoriaController::index');
    $routes->get('categorias/nova', 'Admin\CategoriaController::nova');
    $routes->post('categorias/salvar', 'Admin\CategoriaController::salvar');
    $routes->get('categorias/editar/(:num)', 'Admin\CategoriaController::editar/$1');
    $routes->post('categorias/atualizar/(:num)', 'Admin\CategoriaController::atualizar/$1');
    $routes->get('categorias/excluir/(:num)', 'Admin\CategoriaController::excluir/$1');

    // projetos
    $routes->get('projetos', 'Admin\ProjetoController::index');
    $routes->get('projetos/novo', 'Admin\ProjetoController::novo');
    $routes->post('projetos/salvar', 'Admin\ProjetoController::salvar');
    $routes->get('projetos/editar/(:num)', 'Admin\ProjetoController::editar/$1');
    $routes->post('projetos/atualizar/(:num)', 'Admin\ProjetoController::atualizar/$1');
    $routes->get('projetos/excluir/(:num)', 'Admin\ProjetoController::excluir/$1');

    //gerencia usuarios
    $routes->get('usuarios', 'Admin\UsuarioController::index');
    $routes->get('usuarios/aprovar/(:num)', 'Admin\UsuarioController::aprovar/$1');
    $routes->get('usuarios/bloquear/(:num)', 'Admin\UsuarioController::bloquear/$1');
    $routes->get('usuarios/promover/(:num)', 'Admin\UsuarioController::promover/$1');
    $routes->get('usuarios/despromover/(:num)', 'Admin\UsuarioController::despromover/$1');
    $routes->get('usuarios/excluir/(:num)', 'Admin\UsuarioController::excluir/$1');

});
