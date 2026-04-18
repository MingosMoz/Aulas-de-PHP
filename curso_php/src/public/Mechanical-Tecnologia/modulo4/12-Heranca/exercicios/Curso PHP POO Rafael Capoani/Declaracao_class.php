<?php

class Pessoa {

    public $nome;
    public $idade;

    public function Falar() {
        echo $this->nome. " de " .$this->idade. " cabou de falar";
    }
}

$rodrigo = new Pessoa();
$rodrigo->nome = "Mingos Ernesto";
$rodrigo->idade = 25;
$rodrigo->Falar();