<?php

require 'helpers.php';

// 1 - array_chunk(array $array, int $length, bool $preserve_keys = false): array
echo '// 1 - array_chunk(array $array, int $length, bool $preserve_keys = false): ' . '<br>';

$items = ['a' => 1, 'b' => 2, 'c' => 3, 'b' => 4, 'e' => 5];

prettyPrintArray(array_chunk($items, 2, true));

// 2 - array_combine(array $keys, array $values): array
echo '// 2 - array_combine(array $keys, array $values):' . '<br>';

$array1 = ['a', 'b', 'c'];
$array2 = [5, 10, 15];

prettyPrintArray(array_combine($array1, $array2));

// 3 - array_filter(array $array, callable|null $callback = null, int $mode = 0): array
echo '// 3 - array_filter(array $array, callable|null $callback = null, int $mode = 0): ' . '<br>';

$array = [1, 2, 3, 4, 5, 6, 7, 8, 9, 10];

$even = array_filter($array, fn($number, $key) => $number % 2 === 0, ARRAY_FILTER_USE_BOTH);
$even = array_values($even);

prettyPrintArray($even);

// 4 - array_keys(array $array, mixed $search_value, bool $strict = false): array
echo '// 4 - array_keys(array $array, mixed $search_value, bool $strict = false): ' . '<br>';

$array = ['a' => 5, 'b' => 10, 'c' => 15, 'd' => 5, 'e' => 10];

$keys = array_keys($array, 10);

prettyPrintArray($keys);

// 5 - array_map(callable|null $callback, array $array, array ...$arrays): array
echo '// 5 - array_map(callable|null $callback, array $array, array ...$arrays): ' . '<br>';

$array = [1, 2, 3, 4, 5, 6];

$array = array_map(fn($number) => $number * 3, $array);

prettyPrintArray($array);

// 6 - array_merge(array ...$arrays): array
echo '// 6 - array_merge(array ...$arrays): ' . '<br>';

$array1 = [1, 2, 3];
$array2 = ['a' => 4, 'b' => 5, 'c' => 6];
$array3 = [7, 8, 9, 'b' => 10];

$merged = array_merge($array1, $array2, $array3);

prettyPrintArray($merged);

// 7 - array_reduce(array $array, callable $callback, mixed $initial_value = null): mixed
echo '// 7 - array_reduce(array $array, callable $callback, mixed $initial_value = null): ' . '<br>';

$invoiceItems = [
    ['price' => 9.99, 'qty' => 3, 'desc' => 'Item 1'],
    ['price' => 29.99, 'qty' => 1, 'desc' => 'Item 1'],
    ['price' => 149, 'qty' => 1, 'desc' => 'Item 1'],
    ['price' => 14.99, 'qty' => 2, 'desc' => 'Item 1'],
    ['price' => 4.99, 'qty' => 4, 'desc' => 'Item 1'],
];

$total = array_reduce($invoiceItems, fn($sum, $item) => $sum + $item['qty'] * $item['price'], 500);

echo $total . '<br><br>';

// 8 - array_search(mixed $needle, array $haystack, bool $strict = false): int|string|false
echo '// 8 - array_search(mixed $needle, array $haystack, bool $strict = false): int|string|false' . '<br>';

$array = ['a', 'b', 'c', 'D', 'E', 'ab', 'bc', 'cd', 'b', 'd'];

$key = array_search('D', $array);

var_dump($key);
echo '<br><br>';
echo '<br>';
echo '<br>';

// 9 - Diferença entre arrays pelas chaves / Difference between arrays by key
echo '// 9 - find difference between arrays by key' . '<br>';

$array1 = ['a' => 1, 'b' => 2, 'c' => 3, 'd' => 4, 'e' => 5];
$array2 = ['f' => 4, 'g' => 5, 'i' => 6, 'j' => 7, 'k' => 8];
$array3 = ['l' => 3, 'm' => 9, 'n' => 10];

// Retorna os elementos de $array1 cujas chaves não existem nos outros arrays
$result = array_diff_key($array1, $array2, $array3);
prettyPrintArray($result);

echo '<br>';
echo '<br>';

// 10 - Ordenar array pelos valores / Sort array by value
echo '// 10 - sort array by value' . '<br>';

$array = ['d' => 3, 'b' => 1, 'c' => 4, 'a' => 2];

prettyPrintArray($array); // Antes da ordenação / Before sorting

asort($array);            // Ordena pelos valores mantendo as chaves / Sort by value, keep keys

prettyPrintArray($array); // Depois da ordenação / After sorting

echo '<br>';
echo '<br>';

// 11 - Desestruturação de array / Array destructuring
echo '// 11 - array destructuring:' . '<br>';

$array = [1, 2, 3, 4];

// Atribui os valores às variáveis / Assign values to variables
[$a, $b, $c, $d] = $array;

echo $a . ',' . $c . '<br />'; // Imprime 1 e 3 / Prints 1 and 3