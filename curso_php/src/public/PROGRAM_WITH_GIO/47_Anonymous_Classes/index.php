<?php

// require_once

require_once __DIR__ . '/ClassA.php';


use App\ClassA;

$obj = new ClassA(1, 2);

var_dump($obj->bar());
