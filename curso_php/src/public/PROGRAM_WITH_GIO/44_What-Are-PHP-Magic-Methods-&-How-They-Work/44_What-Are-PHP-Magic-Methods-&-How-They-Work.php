<?php

declare(strict_types=1);

// 📄 Carregamento da classe Invoice
require_once __DIR__ . '/invoice.php';

// 📦 Autoloader do Composer (opcional, se necessário futuramente)
/*
$autoloadPaths = [
    __DIR__ . '/../vendor/autoload.php',
    __DIR__ . '/../../../vendor/autoload.php',
    '/var/www/vendor/autoload.php',
];

foreach ($autoloadPaths as $path) {
    if (file_exists($path)) {
        require_once $path;
        break;
    }
}
*/

use App\Invoice;

// 🧾 Instanciação e exibição
$invoice = new Invoice();

echo "Valor da fatura: " . $invoice->amount . PHP_EOL;