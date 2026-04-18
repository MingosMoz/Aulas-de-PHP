<?php

class Produto{

    private $descricao;
    private $estoque;
    private $preco;

    public function setDescricao($descricao){
        if(is_string($descricao))
        {
            $this->descricao = $descricao;
        }
    }

public function getDescricao()
{
    return $this->descricao;
}

    public function setEstoque($estoque){
        if(is_numeric($estoque) and $estoque >= 0)
        {
            $this->estoque = $estoque;
        }
    }
public function getEstoque(){
    return $this->estoque;
}    

    public function setPreco($preco){
       if(is_numeric($preco) and $preco >=0)
    {
        $this->preco = $preco;
    }
}    

public function getPreco(){
    return $this->preco;
}


public function aumentarEstoque($unidades)
{
    if(is_numeric($unidades) and $unidades >=0)
    {
        $this->estoque += $unidades;
    }
}

public function diminuirEstoque($unidades)
{
    if(is_numeric($unidades) and $unidades >=0)
    {
        $this->estoque -= $unidades;
    }
}

public function reajustarPreco($percentual)
{
    if(is_numeric($percentual) and $percentual >=0)
    {
        $this->preco *= (1+($percentual/100));
    }
}

}

$p1 = new Produto;
$p1->setDescricao("Chocolate");
$p1->setEstoque(10);
$p1->setPreco(8);

// echo "<pre>";
// var_damp($p1);
// echo "/<pre>;

echo "O estoque de {$p1->getDescricao()} eh {$p1->getEstoque()} <br>";
echo "O preco de {$p1->getDescricao()} he {$p1->getPreco()} <br>";



$p1->aumentarEstoque(10);
$p1->diminuirEstoque(5);
$p1->reajustarPreco(50);

// echo "<pre>";
// var_damp($p1);
// echo "/<pre>;

echo "O estoque de {$p1->getDescricao()} eh {$p1->getEstoque()} <br>";
echo "O preco de {$p1->getDescricao()} he {$p1->getPreco()} <br>";


?>