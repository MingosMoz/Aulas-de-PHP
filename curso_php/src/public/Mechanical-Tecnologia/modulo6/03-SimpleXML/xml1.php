<?php
// Manipulação de xml usando a biblioteca simplexml
$xml = simplexml_load_file('paises.xml');

echo '<pre>';
var_dump($xml);