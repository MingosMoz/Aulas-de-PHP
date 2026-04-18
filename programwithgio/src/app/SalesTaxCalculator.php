<?php

declare(strict_types = 1);

namespace App;

class SalesTaxCalculator
{

    public function calcute(float|int $total): float
    {
        return round($total * 7 / 100, 2);
    }
}