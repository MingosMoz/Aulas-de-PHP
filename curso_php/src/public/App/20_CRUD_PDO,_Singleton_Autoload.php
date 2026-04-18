<?php

require_once __DIR__ . '/../vendor/autoload.php';

echo '<pre>';

// $produto = new \App\Model\Produto();
// $produto->setId(2);
// $produto->setNome('Cadeira Gamer');
// $produto->setDescricao('Gamer2');

$produtoDao = new \App\Model\ProdutoDao();
// $produtoDao->update($produto);
// $produtoDao->create($produto);
$produtoDao->delete(2);

$produtoDao->read();

foreach($produtoDao->read() as $produto):
    echo $produto['nome']."<br>".$produto['descricao']."<hr>";
endforeach;
