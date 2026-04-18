<?php

require_once 'classes/ar/ProdutoComTransacaoLog.php';
require_once 'classes/api/Connection.php';
require_once 'classes/api/Transaction.php';
require_once 'classes/api/Logger.php';
require_once 'classes/api/LoggerTXT.php';

try {

    Transaction::open('estoque');
    Transaction::setLogger(new LoggerTXT('log.txt'));

    $produto = new Produto;
    $produto->descricao      = 'cafe torrado';
    $produto->estoque        = 100;
    $produto->preco_custo    = 7.50;
    $produto->preco_venda    = 10.00;
    $produto->codigo_barras  = '1234567890123';
    $produto->data_cadastro  = date('Y-m-d');
    $produto->origem         = 'N';
    $produto->save();

    Transaction::close();

} catch (Exception $e) {
    echo "Erro: " . $e->getMessage();
}