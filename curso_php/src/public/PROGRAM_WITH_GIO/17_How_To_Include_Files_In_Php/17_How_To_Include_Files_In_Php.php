<?php

/** require / require_one /include / incluide_once */
$x = 5;

require_once 'file.php';

echo $x . '<br />';

require_once 'file.php';

echo $x . '<br />';

echo '<pre>';
echo 'Hello World';