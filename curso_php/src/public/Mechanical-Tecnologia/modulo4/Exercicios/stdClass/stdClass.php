<?php

    $obj = (object) array('foo' => 'bar');

    echo '<pre>';
    var_dump($obj);
    echo '</pre>';

    $json = '{"foo":"bar"}';


    echo '<pre>';
    var_dump(json_decode($json));
    echo '</pre>';

    $obj = new stdClass();
    $obj->foo = 42;
    $obj->{1} = 42;

    echo '<pre>';
    var_dump($obj);
    echo '</pre>';
?>