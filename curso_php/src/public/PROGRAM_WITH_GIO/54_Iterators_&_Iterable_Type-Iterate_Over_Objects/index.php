<?php

use App\Invoice;
use App\InvoiceCollection;

require_once __DIR__ . '/Invoice.php';
require_once __DIR__ . '/InvoiceCollection.php';

$invoiceCollection = new InvoiceCollection([
    new Invoice(15),
    new Invoice(25),
    new Invoice(50)
]);

foreach ($invoiceCollection as $invoice) {
    var_dump($invoice);
    echo $invoice->id . ' - ' . $invoice->amount . PHP_EOL;
}