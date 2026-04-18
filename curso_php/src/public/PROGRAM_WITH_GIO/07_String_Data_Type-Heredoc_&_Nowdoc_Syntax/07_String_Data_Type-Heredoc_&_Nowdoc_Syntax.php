<?php

/* <STRINGS></STRINGS> */

$firstname = 'Willl';
$lastName = 'Smith';

$name = $firstname . ' ' . $lastName;

echo $name . '<br />';

$name[1] = 'I';

var_dump($name);




/*STRING */

$x =  1;
$y = 2;

// Heredoc

$text = <<<TEXT
Line 1 $x
line 2 $y
Line 3 ' "
TEXT;

echo nl2br($text);

// Nowdoc

<<<TEXT
Line 1
line 2
Line 3 ' "
TEXT;

echo '<br />';
echo nl2br($text);
