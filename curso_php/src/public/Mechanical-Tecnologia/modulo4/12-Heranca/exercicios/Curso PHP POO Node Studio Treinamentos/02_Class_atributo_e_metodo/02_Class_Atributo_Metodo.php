<?php

class Pessoa{
    public $nome;
    public $idade;

    public function falar(){
        echo $this->nome. " de " .$this->idade. " acabou de falar";
    }
}

$p = new Pessoa();
$p->nome = "Domingos Ernesto";
$p->idade = 36;
$p->falar();

