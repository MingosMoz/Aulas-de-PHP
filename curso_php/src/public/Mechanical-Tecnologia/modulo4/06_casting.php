<?php


$produto = new stdClass;
$produto->descricao = "Chocolate";
$produto->estoque = 100;
$produto->preco = 7;


echo '<pre>';
var_dump($produto);
echo '</pre>';
echo $produto->estoque;

$vetor1 = (array) $produto;

echo "<pre>";
var_dump($vetor1);
echo "</pre>";

echo $vetor1["estoque"];

$vetor2 = ['descricao'=> 'cafe',
            'estoque'=> 100,
            'preco'=> 7];
$produto2 = (object) $vetor2;

echo '<pre>';
var_dump($produto2);
echo "</pre>";
echo $produto2->preco;

            



?>