<?php

// Exercicio 1: Sistema de Biblioteca
// Enunciando:
// Crie um sistema simples de Biblioteca usando composicao:
// Uma Classe Livro com prpriedades: titulo, autor
// Uma classe Prateleira que compoe varios livros
// Uma classe Biblioteca que compoe varios pratileiras


class Livro{
    private $titulo;
    private $autor;

    public function __construct($titulo, $autor)
    {
        $this->titulo = $titulo;
        $this->autor = $autor;
    }

    public function getInformacao(){
        return "{$this->titulo} por {$this->autor}";
    }
}

class Pratileira{
    private $livros = [];
    private $capacidade;

    public function __construct($capacidade = 10)
    {
        $this->capacidade = $capacidade;
    }

    public function adicionarLivro(Livro $livro){
        if(count($this->livros) < $this->capacidade){
            $this->livros[] = $livro;
            return true;
        }
        return false;
    }

    public function listarLivros(){
        foreach($this->livros as $livros){
            echo $livros->getInformacao()."<br>";
        }
    }
}

class Biblioteca{
    private $prateleiras = [];

    public function adicionarPratelira(Pratileira $pratileira){
        $this->prateleiras[] = $pratileira;
    }

    public function encontrarLivro($titulo){
        foreach($this->prateleiras as $prateleira){

            echo "Buscando na pratileira..<br>";
        }
    }
}


$livro1 = new Livro("Javascript", "Gilberto manuel");
$livro2 = new Livro("PHP Mocambique", "Antonio Machava");

$livro3 = new Livro("Base de Dados", "Gilberto manuel");
$livro4 = new Livro("Html", "Mingos Ernesto");

$prateleira = new Pratileira();
$prateleira->adicionarLivro($livro1);
$prateleira->adicionarLivro($livro2);
$prateleira->listarLivros();

$prateleira2 = new Pratileira();
$prateleira2->adicionarLivro($livro3);
$prateleira2->adicionarLivro($livro4);
$prateleira2->listarLivros();

$biblioteca = new Biblioteca();
$biblioteca->adicionarPratelira($prateleira);
$biblioteca->adicionarPratelira($prateleira2);
$biblioteca->encontrarLivro("Aprenda sempre");

// echo "<pre>";
// print_r($biblioteca);
// echo "</pre>";

?>