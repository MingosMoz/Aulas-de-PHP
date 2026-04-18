<?php

require_once 'PaymentProfile.php';

class Customer
{
    public ?PaymentProfile $PaymentProfile = null;

    public function __construct()
    {
        $this->PaymentProfile = new PaymentProfile();
    }
}