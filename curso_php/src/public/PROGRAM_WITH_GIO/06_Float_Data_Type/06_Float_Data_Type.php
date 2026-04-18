<?php

/*FLOATS */

$x = ceil((0.1 + 0.7) * 10);

echo $x;


$x = 0.23;
$y = 1 - 0.77;

echo '<pre>';

var_dump($x, $y);

if ($x === $y) {
    echo 'Yes';

} else {
    echo 'No';
}