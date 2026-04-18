<?php

// Definição da classe Produto
class Produto {

    // Propriedades (atributos) da classe
    public $nome;   // Armazena o nome do produto
    public $preco;  // Armazena o preço do produto

    // Método construtor para inicializar os atributos ao criar um novo objeto
    public function __construct($nome, $preco) {
        $this->nome = $nome;  // Define o nome do produto
        $this->preco = $preco; // Define o preço do produto
    }

    // Método para exibir as informações do produto
    public function exibir() {
        echo "Produto: $this->nome | Preço: $this->preco MZN"; // Exibe os atributos formatados
    }
}

// Criando um novo objeto da classe Produto
$produto = new Produto("Livro", 450);  // Instancia um produto com nome "Livro" e preço "450 MZN"

$produto->exibir(); // Chama o método exibir(), que imprime as informações do produto

echo "<br>";  // Insere uma quebra de linha para melhor visualização

// Usa var_dump() para mostrar informações detalhadas sobre o objeto (tipo, valores das propriedades, etc.)
var_dump($produto);

?>