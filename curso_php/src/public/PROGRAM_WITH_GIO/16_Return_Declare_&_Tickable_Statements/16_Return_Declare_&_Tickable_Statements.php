<?php

/** return / declare / goto */


    // return
function sum(int $x, int $y) {
    $z = $x + $y;

    return $z;
}

$x = sum(5, 10);

echo $x;

// return;

// echo '<br />';
// echo 'Hello World';

    // Declare

// declare - ticks
function onTick() {
    echo 'Tick<br />';
}

register_tick_function('OnTick');

declare(ticks=3);

$i = 0;
$length = 10;

while ($i < $length) {
    echo $i++ . '<br />';
}


// declare - encoding




// declare - strict_types => Nota importante a declaracao do declare(strict_types=1) deve esta antes de qualquer uma linha ou seja deve ser o primeiro.


// declare(strict_types=1);

// function sum(int $x, int $y) {
// return $x + $y;

// }

// echo sum(1, 10);

