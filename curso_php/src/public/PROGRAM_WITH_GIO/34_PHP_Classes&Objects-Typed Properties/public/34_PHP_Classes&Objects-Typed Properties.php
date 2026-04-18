<?php

declare(strict_types=1);

require_once '../Transaction.php';

// Classes & Objects



$transaction1 = (new Transaction(100, 'Transaction 1'))
    ->addTax(8)
    ->applyDiscount(10);

$transaction2 = (new Transaction(100, 'Transaction 2'))
    ->addTax(8)
    ->applyDiscount(15)
    ->getAmount();


var_dump($transaction1->getAmount(), $transaction1->getAmount());