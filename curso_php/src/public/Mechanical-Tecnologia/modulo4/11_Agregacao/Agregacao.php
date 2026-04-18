<?php
require_once 'Classes/Cesta.php';
require_once 'Classes/Produto.php';

$c1 = new Cesta;

$p1 = new Produto('Chocolate', 10, 5);
$p2 = new Produto('Cafe', 100, 7);
$p3 = new Produto('Mostarda', 50, 37);

$c1->addItem($p1);
$c1->addItem($p2);
$c1->addItem($p3);


// echo '<pre>';
// print_r($c1);
// echo '</pre>';

foreach($c1->getItens() as $item){
    print "Item: {$item->getDescricao()} <br>";
}


?>