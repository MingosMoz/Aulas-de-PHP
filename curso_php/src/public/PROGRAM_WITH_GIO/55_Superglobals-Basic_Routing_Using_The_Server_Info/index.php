<?php

declare(strict_types=1);

require_once __DIR__ . '/Router.php';
require_once __DIR__ . '/Exceptions/RouteNotFoundException.php';
require_once __DIR__ . '/Classes/Home.php';
require_once __DIR__ . '/Classes/Invoice.php';

use App\Router;
use App\Exceptions\RouteNotFoundException;
use App\Classes\Home;
use App\Classes\Invoice;

$router = new Router();

$router
    ->register('/', [Home::class, 'index'])
    ->register('/invoices', [Invoice::class, 'index'])
    ->register('/invoices/create', [Invoice::class, 'create']);

// Normaliza a URI removendo subdiretórios
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');
$route = '/' . trim(str_replace($base, '', $uri), '/');

try {
    echo $router->resolve($route);
} catch (RouteNotFoundException $e) {
    http_response_code(404);
    echo '404 - Página não encontrada';
}