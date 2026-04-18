<?php

/** variable, anonymous & arraw functions  */

function sub(int|float ...$number): int|float {
    return array_sum($number);


}

$x = 'sum';

if (is_callable($x)) {
echo $x(1, 2, 3, 4);
}else {
    echo 'Not Callable';
}


/**Anonymous function */

$array = [1, 2, 3, 4];

$array2 = array_map(function($element) {
    return $element * 2;
}, $array);

echo '<pre>';
print_r($array);

print_r($array);
echo '</pre>';

/**Arraw function */

$array = [1, 2, 3, 4];

$array2 = array_map(function($number) {
    return $number * $number;
}, $array);

echo '<pre>';
print_r($array2);
echo '</pre>';