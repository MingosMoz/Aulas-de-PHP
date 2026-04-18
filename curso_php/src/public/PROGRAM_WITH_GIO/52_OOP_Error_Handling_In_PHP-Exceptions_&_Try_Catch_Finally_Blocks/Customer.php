<?php

namespace App;

class Customer
{
    private string $billingInfo;

    public function __construct(string $billingInfo = '')
    {
        $this->billingInfo = $billingInfo;
    }

    public function getBillingInfo(): string
    {
        return $this->billingInfo;
    }
}