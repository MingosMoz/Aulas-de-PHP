<?php

declare(strict_types=1);

// Autoloader manual estilo PSR-4
spl_autoload_register(function ($class) {
    $path = __DIR__ . '/../' . str_replace('\\', '/', $class) . '.php';

    if (file_exists($path)) {
        require_once $path;
    } else {
        echo "Arquivo não encontrado: $path\n";
    }
});

// Uso da classe com namespace correto
use PaymentGateway\Paddle\Transaction;

$paddleTransaction = new Transaction();