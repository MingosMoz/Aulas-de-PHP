<?php
/*
🧪 Exercício 2: Classe Produto com Construtor e Validação
Objetivo: Criar um produto com validação de preço usando encapsulamento.

Descrição:
Crie a classe Produto com os atributos:
nome (string)
preco (float)
Ambos devem ser privados.

Implemente:
Um construtor para inicializar nome e preco.
Getters e Setters, com o setter de preco validando que o valor seja positivo (se for negativo, definir como 0).
Um método exibir() que imprime as informações do produto.
Exemplo:
$produto = new Produto("Caneta", -5);
$produto->exibir(); // Deve mostrar: Caneta - Preço: 0
*/

class Produto
{
    private $nome;
    private $preco;

    public function __construct($nome, $preco)
    {
        $this->setNome($nome);
        $this->setPreco($preco);
        
    }


    public function setNome($nome)
    {
        if (is_string($nome)) {
            $this->nome = $nome;
        }
    }

    public function getNome()
    {
        return $this->nome;
    }

    public function setPreco($preco)
    {
        if (is_numeric($preco) and $preco > 0) {
            $this->preco = $preco;
        }else{
            $this->preco = 0;
        }
    }
    public function getPreco()
    {
        return $this->preco;
    }
    
    public function exibir(){
        return $this->getNome() . " - preco: ". $this->getPreco();
    }
}

$produto = new Produto("Caneta", 1.5);
echo $produto->exibir(); 