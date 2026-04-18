<?php
/*
Exercício 4: Classe Carro com Atributos Encapsulados e Métodos
Objetivo: Simular um carro com velocidade controlada.

Descrição:
Crie a classe Carro com:
modelo (string)
velocidade (float, inicia com 0)

Encapsular os atributos. Métodos:
acelerar($valor) – aumenta a velocidade
frear($valor) – diminui a velocidade, sem ir abaixo de 0
getVelocidade()

Exemplo de uso:
$carro = new Carro("Toyota");
$carro->acelerar(50);
$carro->frear(20);
echo $carro->getVelocidade(); // 30

*/

class Carro{

    private $modelo;
    private $velocidade;

public function __construct($modelo, $velocidade)
{
    $this->setModelo($modelo);
    $this->setVelocidade($velocidade);
    
}
    public function setModelo($modelo){
        if(is_string($modelo))
        {
            $this->modelo = $modelo;
        }
}

public function getModel(){
     return $this->modelo;
    }


public function setVelocidade($velocidade){
    if(is_numeric($velocidade) and $velocidade >=0)
    {
        $this->velocidade = $velocidade;
    }
    
}

public function getVelocidade(){
    return $this->velocidade;
    }


public function acelerar($incremento){
    if (is_numeric($incremento)){
        $this->velocidade += $incremento;
    }
} 

public function frear($reducao){
    if (is_numeric($reducao)){
        $this->velocidade = max(0, $this->velocidade - $reducao);
    }
} 
}

$carro = new Carro("Toyota", 0);
$carro->acelerar(50);
$carro->frear(20);
echo $carro->getVelocidade();


?>