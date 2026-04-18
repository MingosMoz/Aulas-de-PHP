<?php

$xml = simplexml_load_file('paises.xml');
// Percorrendo os elementos de um documento xml
foreach($xml->children() as $elemento  => $valor){
    print "$elemento : $valor <br>";
}