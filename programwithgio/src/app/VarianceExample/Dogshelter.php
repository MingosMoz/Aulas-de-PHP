<?php

declare (strict_types = 1);

namespace App\VarianceExample;

class Dogshelter implements AnimalShelter
{
    public function adopt(string $name): Dog
    {
        return new Dog($name);
    }
}