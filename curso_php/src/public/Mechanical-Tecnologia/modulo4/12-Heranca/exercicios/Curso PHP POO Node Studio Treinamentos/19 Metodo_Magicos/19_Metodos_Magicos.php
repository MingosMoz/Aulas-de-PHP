<?php

// clone *
// construct *
// invoke *
// tostring *
// get *
// set *

class Pessoa {
    private $dados = array();

    public function __set($nome, $valor) {
        $this->dados[$nome] = $valor;
    }

    public function __get($nome) {
        return $this->dados[$nome];
    }

    public function __tostring() {
        return "Tentei impprimir o objecto";
    }

    public function __invoke() {
        return "Objecto como funcao";
    } 
}

$pessoa = new Pessoa();
$pessoa->nome = "Domingos";
$pessoa->idade = 36;
$pessoa->sexo = "M";

echo $pessoa();