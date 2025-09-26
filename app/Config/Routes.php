<?php

use App\Controllers\Api\V1\CollectionRecordsController;
use App\Controllers\Api\V1\CompaniesController;
use App\Controllers\Api\V1\LoginController;
use App\Controllers\Api\V1\ManagerCollectionsRequestsController;
use App\Controllers\Api\V1\PointsController;
use App\Controllers\Api\V1\RegisterController;
use App\Controllers\Api\V1\RoutesController;
use App\Controllers\Api\V1\UserCollectionsRequestsController;
use App\Controllers\Api\V1\UserController;
use App\Controllers\Api\V1\WasteTypesController;
use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

//auth routes
service('auth')->routes($routes);

$routes->group('api', ['namespace' => ''], static function ($routes) {

    //Rotas para Registro
    $routes->post('register', [RegisterController::class, 'create']);
    $routes->options('register', static function () {});
    $routes->options('register/(:any)', static function () {});

    //Rotas para Login
    $routes->post('login', [LoginController::class, 'create']);
    $routes->options('login', static function () {});
    $routes->options('login/(:any)', static function () {});

    $routes->group('', ['filter' => 'jwt'], static function ($routes) {

        //Rotas para Empresas
        $routes->resource('companies', ['controller' => CompaniesController::class, 'except' => 'new,edit']);
        $routes->options('companies', static function () {});
        $routes->options('companies/(:any)', static function () {});

        //Rotas de coletas
        $routes->resource('routes', ['controller' => RoutesController::class, 'except' => 'new,edit']);
        $routes->options('routes', static function () {});
        $routes->options('routes/(:any)', static function () {});

        //Rotas de points
        $routes->resource('points', ['controller' => PointsController::class, 'except' => 'new,edit']);
        $routes->options('points', static function () {});
        $routes->options('points/(:any)', static function () {});

        //Rotas tipos de resíduos
        $routes->resource('waste-types', ['controller' => WasteTypesController::class, 'except' => 'new,edit']);
        $routes->options('waste-types', static function () {});
        $routes->options('waste-types/(:any)', static function () {});

        //Rotas registro das coletas
        $routes->resource('collection-records', ['controller' => CollectionRecordsController::class, 'only' => 'show,create,delete']);
        $routes->options('collection-records', static function () {});
        $routes->options('collection-records/(:any)', static function () {});

        //Rotas para usuários
        $routes->get('user', [UserController::class, 'index']);
        $routes->options('user', static function () {});
        $routes->options('user/(:any)', static function () {});

        //Rotas requisiçoes de cidadãos
        $routes->resource('collection-requests', ['controller' => UserCollectionsRequestsController::class, 'except' => 'new,edit']);
        $routes->options('collection-requests', static function () {});
        $routes->options('collection-requests/(:any)', static function () {});

        $routes->group('', ['filter' => 'group:superadmin'], static function ($routes) {
            //Rotas do superadmin
            $routes->resource('manager-collections', ['controller' => ManagerCollectionsRequestsController::class, 'except' => 'new,edit,create']);
            $routes->options('manager-collections', static function () {});
            $routes->options('manager-collections/(:any)', static function () {});
        });
    });
});
