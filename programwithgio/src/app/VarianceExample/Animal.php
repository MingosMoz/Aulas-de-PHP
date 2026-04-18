<?php

declare(strict_types=1);

namespace App\VarianceExample;

class Animal
{
    protected string $name;

    public function __construct(string $name)
    {
        $this->name = $name;
    }

    public function speak(): void
    {
        echo $this->name . " makes a sound";
    }

    // Agora aceita Food (AnimalFood também é válido se herdar de Food)
    public function eat(Food $food): void
    {
        echo $this->name . " is eating " . $food->getName();
    }
}