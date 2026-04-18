<?php

declare(strict_types=1);

namespace App\Services;

class SalesTaxService
{
    public function calculate(float $amount, array $customer): float
    {
        // Simula imposto de 15%
        return $amount * 0.15;
    }
}