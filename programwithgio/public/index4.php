<?php

declare(strict_types=1);

use Dotenv\Dotenv;
use App\App;
use App\Config;
use App\Container;
use App\Router;
use App\Models\Invoice;

require_once __DIR__ . '/../vendor/autoload.php';
// Define view path for the View class (used by View::render())
if (! defined('VIEW_PATH')) {
	define('VIEW_PATH', __DIR__ . '/../views');
}

// Carrega variáveis de ambiente
$dotenv = Dotenv::createImmutable(dirname(__DIR__));
$dotenv->load();

// Configuração
$config = new Config($_ENV);
$container = new Container();

// Cria Router passando o Container
$router = new Router($container);

// Registra rotas manualmente
$router->get('/', [\App\Controllers\HomeController::class, 'index']);
$router->post('/invoice', [\App\Controllers\InvoiceController::class, 'create']);

// Inicializa App (isto inicializa static::$db)
$app = new App($container, $router, $_SERVER, $config);

// Render the invoices listing using the existing controller so
// `index4.php` shows the same information as `GET /invoices`.
// Note: previously this script created a test invoice. Creating
// invoices on every web request is usually undesirable, so that
// behavior was removed to make this a viewer endpoint.

// Dispatch to controller and render view
$controller = new \App\Controllers\InvoiceController();
$view = $controller->index();
echo $view;