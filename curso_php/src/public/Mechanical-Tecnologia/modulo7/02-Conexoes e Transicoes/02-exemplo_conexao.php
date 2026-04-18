<?php
try{

    Transaction::open('estoque');
    $produto = new Produto;
    $produto->descricao      = 'cafe torrado';
    $produto->estoque        = 100;
    $produto->preco_custo    = 7.50;
    $produto->preco_venda    = 10.00;
    $produto->codigo_barras  = '1234567890123';
    $produto->data_cadastro  = date('Y-m-d');
    $produto->origem         = 'N';
    $produto->save();

}catch(Exception $e){
    echo "Erro: " . $e->getMessage();
}