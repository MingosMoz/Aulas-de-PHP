<?php

declare(strict_types=1);

namespace App\VarianceExample;

class CatShelter
{
    public function adopt(string $name): Cat
    {
        return new Cat($name);
    }
}

class DogShelter
{
    public function adopt(string $name): Dog
    {
        return new Dog($name);
    }
}