<?php

declare(strict_types=1);

namespace App\VarianceExample;

class Dog extends Animal
{
    public function speak(): void
    {
        echo $this->name . " barks";
    }
}