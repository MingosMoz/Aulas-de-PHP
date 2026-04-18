<?php

class Produto{

    private $dados = [];

    public function __set($nome, $valor)
    {
        if($nome === 'preco')
        {
            if($valor < 0){
                throw new Exception("Preco nao pode ser negativo");
            }
        }
        $this->dados[$nome] = $valor;
    }

    public function __get($nome){
        if(!isset($this->dados[$nome])){
            return null;
        }
        return $this->dados[$nome];
    }
}

$p = new Produto;
$p->preco = 100; // Chama __set
echo $p->preco; // Chama __get