<?php

require_once __DIR__ . '/CoffeeMaker.php';
require_once __DIR__ . '/LatteTrait.php';
require_once __DIR__ . '/LatteMaker.php';
require_once __DIR__ . '/CappuccinoTrait.php';
require_once __DIR__ . '/CappuccinoMaker.php';
require_once __DIR__ . '/AllInOneCoffeeMaker.php';

$coffeeMaker = new \App\CoffeeMaker();
$coffeeMaker->makeCoffee();

$latteMaker = new \App\LatteMaker();
$latteMaker->makeCoffee();
$latteMaker->makeLatte();

$cappuccinoMaker = new \App\CappuccinoMaker();
$cappuccinoMaker->makeCoffee();
$cappuccinoMaker->makeCappuccino();

$allInOneCoffeeMaker = new \App\AllInOneCoffeeMaker();
$allInOneCoffeeMaker->makeCoffee();
$allInOneCoffeeMaker->makeLatte();
$allInOneCoffeeMaker->makeCappuccino();