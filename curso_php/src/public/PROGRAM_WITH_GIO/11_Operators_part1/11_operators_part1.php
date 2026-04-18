<?php

    // Start with the basics
// Arithmetic operators (+, -, *, / % **)
$x = 10;
$y = 2;

echo '<pre>';
var_dump($x + $y);
var_dump($x - $y);
var_dump($x * $y);
var_dump($x / $y);

// Assignment operators (=, +=, -= *= /= %= **=)
$x = 5;
$x = $x * 3;

echo '<pre>';
echo $x;

// String operators (. for concatenation)
$x = 'hello';
$x = $x . 'World';

echo '<pre>';
echo $x;

// Comparison operators (==, ===, !=, <>)

$x = 5;
$y = 3;

echo '<pre>';

var_dump($x === $y);           // false
var_dump($x /= $y);            // 1.666...
var_dump($x <> $y);            // true
var_dump(($x / $y) === $y);    // false
var_dump(0 == 'Hello'); // false


    // Advance to more complex logic
// Error control (@)
$X = @file('foo.txt');

// Increment/decrement (++, --)
$x = 5;


echo $x++;
echo '<br>';

// Logical operators (&&, ||, !, and, or, xor)
$x = false;
$y = false;

var_dump($x && $y);

function hello() {
    echo 'Hello Word';
    return false;
}

var_dump($x && hello() || true);

// Bitwise operators (&, |, ^, ~ << >>)
$x = 6;
$y = 3;

// 110
//~
//001
// &
//011
// ----
// 001 = 1

var_dump(~$x & $y);


// Array and execution operators    
$x = ['a', 'b', 'c'];
$y = ['d', 'e', 'f', 'g', 'h'];

$z = $x + $y;
print_r($z);

// Array Associative
$x = ['a'=>1, 'b'=>2, 'c'=>3];
$y = ['d'=>4, 'e'=>5, 'f'=>6, 'g'=>7, 'h'=>8];

$z = $x == $y;
var_dump($z);


// Excution Operators ('')

// Type Operators (instanceof)

// Nullsafe Oprator - PHP8 (?)

// Operator precedence
$x = 5 + 3 * 5;

echo $x;
echo '<pre>';
$x = (5 + 3) * 5;

echo $x;

// Operator precedence & Associativity
$x = true;
$x = false;
$z = true;

echo "<pre>";
var_dump($x && $y || $z);



// Modular arithmetic

// Conditional logic