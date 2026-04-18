<?php

/** variable scopes */

// para accessar a variavel global podes passar o paramento ou podemos usar palavra reservada global

// Regular variable
// $x = 5;

// function foo() {
//     global $x;
//     echo $x;
// }

// foo(); 

  
// Static varivel

function getValue() {
    $value = someVeryExpensiveFunction();

    return $value;
}

function someVeryExpensiveFunction() {
    sleep(2);

    return 10;
}

echo getValue() . '<br />';
echo getValue() . '<br />';
echo getValue() . '<br />';
