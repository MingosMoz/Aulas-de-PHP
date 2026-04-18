<?php
require_once 'Classes/dm/Produto.php';
require_once 'Classes/dm/Venda.php';
require_once 'Classes/dm/VendaMapper.php';

try {
    $p1 = new Produto;
    $p1->id = 1;
    $p1->preco = 2;

    $p2 = new Produto;
    $p2->id = 2;
    $p2->preco = 13;

    $venda = new Venda;
    $venda->addItem(12, $p1);

    $conn = new PDO('sqlite:database/estoque.db');
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    VendaMapper::setConnection($conn);
    VendaMapper::save($venda);

    // saída para confirmar
    print "Venda salva com sucesso!<br>";
}
catch (Exception $e) {
    print $e->getMessage();
}