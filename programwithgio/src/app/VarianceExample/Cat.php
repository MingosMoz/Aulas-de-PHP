<?php

declare(strict_types=1);

namespace App\VarianceExample;

class Cat extends Animal
{
    public function speak(): void
    {
        echo $this->name . " meows";
    }
}