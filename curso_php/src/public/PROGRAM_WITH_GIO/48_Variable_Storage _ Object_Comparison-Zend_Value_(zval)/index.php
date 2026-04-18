<?php

use App\CustomInvoice;
use App\Invoice;
use App\Customer;

require_once __DIR__ . '/Invoice.php';
require_once __DIR__ . '/CustomInvoice.php';
require_once __DIR__ . '/Customer.php';

$invoice1 = new Invoice(new \App\Customer('Customer 1'), 25, 'My Invoice');
$invoice2 = new Invoice(new \App\Customer('Customer 2'), 25, 'My Invoice');

echo 'invoice1 == invoice2' . PHP_EOL;
var_dump($invoice1 == $invoice2);

echo 'invoice1 === invoice2' . PHP_EOL;
var_dump($invoice1 === $invoice2);

var_dump($invoice1, $invoice2);

