<?php

require __DIR__ . '/../vendor/autoload.php';

use App\Controllers\HomeController;
use App\Router;
use App\App;
use App\Config;
use App\Controllers\GeneratorExampleController;
use App\Controllers\UserController;
use App\Controllers\InvoiceController;
use Dotenv\Dotenv;
// ⚠️ Usa o teu Container da namespace App
use App\Container;

// Carregando variáveis de ambiente
$dotenv = Dotenv::createImmutable(dirname(__DIR__));
$dotenv->load();

define('STORAGE_PATH', __DIR__ . '/../storage');
define('VIEW_PATH', __DIR__ . '/../views');

// ✅ Agora usa App\Container
$container = new Container();
$router = new Router($container);

$router->registerController(HomeController::class);
$router->registerController(GeneratorExampleController::class);
$router->registerController(InvoiceController::class);
$router->registerController(UserController::class);

(new App($container, [
    'uri'    => $_SERVER['REQUEST_URI'],
    'method' => $_SERVER['REQUEST_METHOD'],
]))->boot()->run();