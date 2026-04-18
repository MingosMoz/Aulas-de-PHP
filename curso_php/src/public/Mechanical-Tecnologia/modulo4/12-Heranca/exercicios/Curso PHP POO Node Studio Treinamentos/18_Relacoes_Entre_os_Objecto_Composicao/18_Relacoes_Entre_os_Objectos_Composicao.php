<?php

// Composicao
// Na Composicao, uma classe cria a instancia de outra classe dentro de si propria, sendo assim, quando ela for destruida, a outra classe tambem sera.

class Pessoa {
    public function atribuiNome($nome) {
        return "O nome da Pessoa e ".$nome;
    }
}

class Exibe {
    public $pessoa;
    public $nome;

    function __construct($nome) {
        $this->pessoa = new Pessoa();
        $this->nome = $nome;
    }

    public function exibeNome() {
        echo $this->pessoa->atribuiNome($this->nome);
    }  

}

$exibe = new Exibe("Domingos");
$exibe->exibeNome();