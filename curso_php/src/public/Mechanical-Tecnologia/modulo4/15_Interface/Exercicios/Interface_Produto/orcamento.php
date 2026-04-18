<?php

require_once 'classes/Orcamento.php';
require_once 'classes/Produto.php';

$o = new Orcamento;
$o->adiciona(new Produto('Maquina de cafe', 10, 299), 1);
$o->adiciona( new Produto('Barbeador eletrico', 10, 170), 1);
$o->adiciona( new Produto('Barra de chocolate', 10, 7), 3);

print $o->calculaTotal();