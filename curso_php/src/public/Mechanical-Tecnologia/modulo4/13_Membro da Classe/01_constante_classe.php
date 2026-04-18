<?php

class Pessoa{
    private $nome;
    private $genero;
    const GENEROS = ['M' => 'Masculino', 'F' => 'Femenino'];


    public function __construct($nome, $genero)
    {
        $this->nome = $nome;
        $this->genero = $genero;
    }

    public function getNome()
    {
        return $this->nome;
    }

    public function getNomeGenero()
    {
        return self::GENEROS[$this->genero];
    }
}


$p1 = new Pessoa('Apolo dos Carintios', 'M');
$p2 = new Pessoa('Frances Mira', 'F');

print $p1->getNome(). '<br>';
print $p1->getNomeGenero(). '<br>';
print $p2->getNome(). '<br>';
print $p2->getNomeGenero(). '<br';

// print Pessoa::GENEROS['F'];