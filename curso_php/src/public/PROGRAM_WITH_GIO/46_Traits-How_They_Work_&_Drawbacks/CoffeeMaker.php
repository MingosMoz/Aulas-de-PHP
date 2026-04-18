<?php

namespace App;

class CoffeeMaker
{
    public function makeCoffee()
    {
        echo static::class . 'is makeing coffee' . PHP_EOL;
    }
}