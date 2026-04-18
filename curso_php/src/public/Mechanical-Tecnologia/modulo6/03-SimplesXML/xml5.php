<?php

// classe que manipula XML
$xml = simplexml_load_file('paises2.xml');

$xml->moeda = 'Metical (MT)';
$xml->geografia->clima = 'Verao';

$xml->addChild('Presidente', 'Venancio Mondlane');

echo $xml->asXML();

file_put_contents('paises2.xml', $xml->asXMl());