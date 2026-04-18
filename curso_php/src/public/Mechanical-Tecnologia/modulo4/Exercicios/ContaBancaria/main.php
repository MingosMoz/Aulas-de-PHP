<?php


// relacionamento de Associacao

require_once 'ContaBancaria.php';
require_once 'Pessoa.php';

$c = new ContaBancaria(123, 456, 999999999);

// echo $c->getContaBancaria();

$p = new Pessoa('Rafael', $c);

echo '<pre>';
// var_dump($p);
echo $p->getConta()->getContaBancaria();

echo '<br><br>';
var_dump($p);

echo '</pre>';

 


?>
