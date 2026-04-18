<?php

// Modificando os dados nas tags e gravando no documento xml
$xml = simplexml_load_file('paises2.xml');

$xml->moeda = 'Metical (MT)';
$xml->geografia->clima = 'Verão';

$xml->addChild('presidente', 'Venâncio Mondlane');

echo $xml->asXML();

file_put_contents('paises2.xml', $xml->asXML());