<?php

abstract class Animal{

    protected $nome;

    public function __construct($nome)
    {
        $this->nome = $nome;
    }

    // Metos abstrato - deve ser implementado pela classes filhas
    abstract public function fazerSom();

    public function dormir(){
        echo $this->nome. "esta dorminindo. \n";
    }
}


class Cachorro extends Animal
{
    public function fazerSom()
    {
        
    }
}
?>