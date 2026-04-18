<?php

use DescontoFixo as GlobalDescontoFixo;

class Produto{

    protected $nome;
    protected $preco;

    public function __construct($nome, $preco)
    {
        $this->nome = $nome;
        $this->preco = $preco;
    }

    public function getPreco(){
        return $this->preco;
    }

    public function getNome(){
        return $this->nome;
    }
}

abstract class Desconto{
    abstract public function calcular($produto);
}

class DescontoPorcentagem extends Desconto{
    private $porcentagem;

    public function __construct($porcentagem)
    {
        $this->porcentagem = $porcentagem;
    }

    public function calcular($produtos){
        $total = 0;
        foreach($produtos as $produto){
            $total += $produto->getPreco();
        }
        return $total * ($this->porcentagem / 100);
    }
}

class Descontofixo extends Desconto{

    private $valor;

    public function __construct($valor)
    {
        $this->valor = $valor;
    }

    public function calcular($produto)
    {
        return $this->valor;
    }
}

class DescontoProgressivo extends Desconto{
    private $porcentagemPorcem;

    public function __construct($porcentagemPorCem)
    {
        $this->porcentagemPorCem = $porcentagemPorCem;
    }

    public function calcular($produto)
    {
        $total = 0;

        foreach($produto as $produto){
            $total += $produto->getPreco();
        }

        $multiplicador = floor($total / 100);
        return $total * ($this->porcentagemPorCem/100) * $multiplicador;
    }
}

class Carrinho{

    private $produto = [];
    private $desconto;

    public function setDesconto(Desconto $desconto){
        $this->desconto = $desconto;
    }

    public function adicionarProduto(Produto $produto){
        $this->produto[] = $produto;
    }

    public function calcularTotal()
    {

        $total = 0;
        foreach($this->produto as $produto){
            $total += $produto->getpreco();
        }

        if($this->desconto){
            $total -= $this->desconto->calcular($this->produto);
        }

        return $total;
    }
}

// Teste
$carrinho = new Carrinho();
$carrinho->adicionarProduto(new Produto("Notebook", 2500));
$carrinho->adicionarProduto(new Produto("mouse", 150));

echo "Testando diferentes descontos: <br>";

$carrinho->setDesconto(new DescontoPorcentagem(10));
echo "10% de desconto: ".$carrinho->calcularTotal(). "<br>";

$carrinho->setDesconto(new GlobalDescontoFixo(300));
echo "R$ 300,00 de desconto: ". $carrinho->calcularTotal(). "<br>";

$carrinho->setDesconto(new DescontoProgressivo(5));
echo "5% progressivo (R$ 26,50 por R$100): ".$carrinho->calcularTotal(). "<br>";
