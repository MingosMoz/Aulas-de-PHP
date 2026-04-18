<?php

namespace App;

class CollectionAgency implements DebtCollector
{
    public function collect(float $owedAmount): float
    {
        return $owedAmount * 0.5;
    }

    public function someMethod(): void
    {
        echo "CollectionAgency: someMethod executado" . PHP_EOL;
    }

    public function anotherMethod(): void
    {
        echo "CollectionAgency: anotherMethod executado" . PHP_EOL;
    }
}