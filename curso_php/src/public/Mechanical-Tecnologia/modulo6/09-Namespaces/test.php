<?php

spl_autoload_register(function($class){
    require_once(str_replace('\\','/', $class) . '.php');
});

use Library\Widgets\Field;

$field = new Field();

echo $field->render();
