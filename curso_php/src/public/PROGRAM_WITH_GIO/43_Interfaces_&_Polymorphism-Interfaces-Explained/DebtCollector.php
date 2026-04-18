<?php

namespace App;

interface DebtCollector extends AnotherInterface, SomeAnotherInterface
{
    public function collect(float $owedAmount): float;
}