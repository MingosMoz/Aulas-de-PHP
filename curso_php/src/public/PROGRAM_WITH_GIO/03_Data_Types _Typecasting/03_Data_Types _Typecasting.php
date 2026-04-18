<?php 

/* Data Types & Types Casting */

# 4 Scalar Types
    #bool - true / flase
    $completed = true;

    #intv - 1, 2, 3, 0, -5 (bo decimal)
    $score = 75;
    
    #float - 1.5, 0.1, 0.005, -15.8
    $price = 0.99;

    #string - "Gio", "Hellow World"
    $greeting = 'Hello Gio';

    var_dump($score);

    echo $completed . '<br />';
    echo $score . '<br />';
    echo $price . '<br />';
    echo $greeting . '<br />';

# 4 Compound Types
    #array
    $companies = [1, 2, 3, 0.5, -9.2, 'A', 'b', true];
    // echo $companies;
    // or 
    echo '<pre>';
    print_r($companies);

    #object
    #callable
    #iterable

# 2 Special Types
    #resource
    #null
    
    function sum(int $x, int $y) {
        var_dump($x, $y);
        echo '<br />';
        return $x + $y;
    }

    $sum = sum(2, '3');

    echo $sum . '<r />';

    var_dump($sum);