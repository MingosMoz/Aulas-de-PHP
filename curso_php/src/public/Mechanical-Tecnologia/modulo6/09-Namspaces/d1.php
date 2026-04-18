<?php

require_once 'a1.php';
require_once 'b1.php';
require_once 'c1.php';

use \Library\Wiidgets\Field;
use \Library\Container\Table;
use \Library\Wiidgets\Form;

echo '<pre>';
var_dump(new Field);
var_dump(new Table);
var_dump(new Form);