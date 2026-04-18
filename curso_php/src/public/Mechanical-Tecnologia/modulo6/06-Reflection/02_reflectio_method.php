<?php

require_once 'veiculo.php';

$rm = new ReflectionMethod('Automovel', 'setPlaca');

print $rm->getName();

print $rm->isPrivate() ? ' E private' : 'Nao e Private';
echo '<br>';
print $rm->isStatic() ? ' Eh estatico' : 'nao e estatico';
echo '<br>';
print $rm->isFinal() ? 'Eh final' : 'nao e final';
echo '<br>';

print_r($rm->getParameters());