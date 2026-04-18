<?php

/* BOOLEANS */

$isComplete = true;

// integer 0 -0 = false
// floats 0.0 -0.0 = false
// '' = false
// '0'= false
// [] = false
// null = false

if ($isComplete) {
    // do somenthing
    echo 'sucess';
} else {
    // do something else
    echo 'fail';
}