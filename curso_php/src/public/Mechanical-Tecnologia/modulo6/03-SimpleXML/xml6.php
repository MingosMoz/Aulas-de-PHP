<?php

// Percorrendo as tags com o mesmo nome 
$xml = simplexml_load_file('paises3.xml');

print 'Nome : '  . $xml->nome . '<br>';
print 'Idioma : ' . $xml->idioma. '<br>';

// Imprimindo um a um
print $xml->estados->nome[0];
print $xml->estados->nome[1];

echo "<br>";
// Usando o ciclo
foreach($xml->estados->nome as $estado){
    print 'Estado: '.$estado . '<br>';
}
