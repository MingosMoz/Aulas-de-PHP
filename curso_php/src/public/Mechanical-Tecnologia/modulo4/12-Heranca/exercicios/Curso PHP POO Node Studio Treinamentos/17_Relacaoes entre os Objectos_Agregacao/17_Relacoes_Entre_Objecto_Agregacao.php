<?php

// Agregacao
// Na agregaca, uma classa precisa da outra para executar sua acao, ou seja, uma classe utiliza a outra como parte de si propria.

class Produto {

    public $name;
    public $valor;

    function __construct($nome, $valor)
    {
        $this->name = $nome;
        $this->valor = $valor;
    }
}

class Carrinho {
    public $produtos;

    public function adiciona(Produto $produto)
    {
       $this->produto[] = $produto; 
    }

    public function exibe() {
        foreach ($this->produto as $produto){
            echo $produto->name. '<br>';
            echo $produto->valor.'<hr>';
        }
    }
}

$produto1 = new Produto("Notebook", "1500");
$produto2 = new Produto("Mouse", "50");


$carrinho = new Carrinho();
$carrinho->adiciona($produto1);
$carrinho->adiciona($produto2);

$carrinho->exibe();