<?php

namespace App;

class Rocky implements DebtCollector
{
    public function collect(float $owedAmount): float
    {
        return $owedAmount * 0.65;
    }

    public function someMethod(): void
    {
        echo "Rocky: someMethod executado" . PHP_EOL;
    }

    public function anotherMethod(): void
    {
        echo "Rocky: anotherMethod executado" . PHP_EOL;
    }
}