<?php

use App\Customer;
use App\Invoice;
use App\MissingBillingInfoException;

require_once __DIR__ . '/Customer.php';
require_once __DIR__ . '/Invoice.php';
require_once __DIR__ . '/MissingBillingInfoException.php';

// Cliente com dados válidos
$customer = new Customer('Av. 25 de Setembro, Maputo');
$invoice = new Invoice($customer);

try {
    $invoice->process(25);
} catch (MissingBillingInfoException $e) {
    echo 'Erro: ' . $e->getMessage() . PHP_EOL;
} catch (\InvalidArgumentException $e) {
    echo 'Erro: ' . $e->getMessage() . PHP_EOL;
} catch (\Throwable $e) {
    echo 'Erro inesperado: ' . $e->getMessage() . PHP_EOL;
}