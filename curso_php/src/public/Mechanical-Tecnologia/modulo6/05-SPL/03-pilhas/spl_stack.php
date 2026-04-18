<?php

// Last In and Fisrt Out - O ultimo a entrar é o ultimo a sair
$ingredientes = new SplStack;

$ingredientes->push('Peixe');
$ingredientes->push('Sal');
$ingredientes->push('Limão');

foreach($ingredientes as $item)
{
    print "Item: ".$item .'<br>';
}

print $ingredientes->count();
echo "<br>";
print $ingredientes->pop();
echo "<br>";

print $ingredientes->count();
echo "<br>";
print $ingredientes->pop();
echo "<br>";

print $ingredientes->count();
echo "<br>";
print $ingredientes->pop();
echo "<br>";