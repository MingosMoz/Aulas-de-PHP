<?php

namespace App;

use App\Customer;
use App\MissingBillingInfoException;

class Invoice
{
    public function __construct(public Customer $customer)
    {
    }

    public function process(float $amount): void
    {
        if ($amount <= 0) {
            throw new \InvalidArgumentException('Invalid invoice amount');
        }

        if (empty($this->customer->getBillingInfo())) {
            throw new MissingBillingInfoException();
        }

        echo 'Processing $' . number_format($amount, 2) . ' invoice -';
        sleep(1);
        echo 'OK' . PHP_EOL;
    }
}