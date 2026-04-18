<?php

use App\App;
use App\Config;
use App\Router;
use App\Container;
use Dotenv\Dotenv;

// importa os controllers que têm atributos
use App\Controllers\CurlController;
use App\Controllers\HomeController;
use App\Controllers\LoginController;
use App\Controllers\InvoiceController;

require_once __DIR__ . '/../vendor/autoload.php';

$dotenv = Dotenv::createImmutable(__DIR__ . '/../');
$dotenv->load();

session_start();

define('STORAGE_PATH', __DIR__ . '/../src/uploads');
define('VIEW_PATH', __DIR__ . '/../views');

// ✅ Instancia o container e registra o binding
$container = new Container();
$container->set(
    \App\Services\PaymentGatewayInterface::class,
    \App\Services\PaddiePayment::class
);

// ✅ Instancia o Router com o container
$router = new Router($container);

// ✅ Registra controllers via atributos
$router->registerController(InvoiceController::class);
$router->registerController(HomeController::class);
$router->registerController(LoginController::class);
$router->registerController(CurlController::class);

$config = new Config($_ENV);

// ✅ Inicialização da aplicação
(new App(
    $container,
    $router,
    ['uri' => $_SERVER['REQUEST_URI'], 'method' => $_SERVER['REQUEST_METHOD']],
    $config
))->run();