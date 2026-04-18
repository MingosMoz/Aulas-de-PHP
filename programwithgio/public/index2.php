<?php

declare(strict_types=1);

use App\VarianceExample\CatShelter;
use App\VarianceExample\DogShelter;
use App\VarianceExample\Food;
use App\VarianceExample\AnimalFood;

require_once __DIR__ . '/../vendor/autoload.php';

$kitty = (new CatShelter())->adopt("Ricky");
$kitty->speak();
echo PHP_EOL;

$doggy = (new DogShelter())->adopt("Mavrik");
$doggy->speak();
echo PHP_EOL;

$banana = new Food("Banana");
$doggy->eat($banana);

$catFood = new AnimalFood("Banana");
$doggy->eat($catFood);