<?php

// Visualizando por cada elemento do documento xml
$xml = simplexml_load_file('paises.xml');

print 'Nome: '    . $xml->nome.'<br>';
print 'Idioma: '  . $xml->idioma.'<br>';
print 'Capital: ' . $xml->capital.'<br>';
print 'Moeda: '   . $xml->moeda.'<br>';
print 'Prefixo: ' . $xml->prefixo.'<br>';