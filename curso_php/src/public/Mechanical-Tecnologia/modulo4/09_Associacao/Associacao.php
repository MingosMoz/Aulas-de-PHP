<?php

require_once 'classes/Fabricante.php';
require_once 'classes/Produto.php';

$p1 = new Produto('Chocolate', 10, 7);
$f1 = new Fabricante('Fabrica de Chocolate', 'Rua tal', '93.3823393.333');

$p1->SetFabricante($f1);

echo "<pre>";
var_dump($p1);
var_dump($f1);
echo "</pre>";

$descricao = $p1->getDescricao();
$nome_fabr = $p1->getFabricante()->getNome();



echo "O Fabricante do Produto {$descricao} eh {$nome_fabr}";