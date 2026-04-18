<?php

// Classe que manipula XML
$xml = simplexml_load_file('paises3.xml');

print 'Nome: ' . $xml->nome . '<br>';
print 'Idioma: ' . $xml->idioma . '<br>';

// Imprimindo um a um
print $xml->estados->nome[0] . '<br>';
print $xml->estados->nome[1] . '<br>';

// Usando o ciclo
foreach ($xml->estados->nome as $estado) {
    print 'Estado: ' . $estado . '<br>';
}
