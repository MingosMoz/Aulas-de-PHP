<?php

// Interfaces definem um contrato que as classes devem seguir, especificamente quais metodos devem ser implementados

interface Veiculo{
    public function acelerar($velocidade);
    public function frear();
    public function trocarMarcha($marcha);
}

class Carro implements Veiculo{

    private $velocidade = 0;
    private $marcha = 1;

    public function acelerar($velocidade)
    {
        echo "Acelerando para {$this->velocidade} km/h <br>";
    }

    public function frear()
    {
        $this->velocidade = 0;
        echo "Freando o carro <br>";
    }

    public function trocarMarcha($marcha)
    {
        $this->marcha = $marcha;
        echo "Trocando para marcha {$this->marcha} <br>";
    }
}

$meuCarro = new Carro();
$meuCarro->acelerar(50);
$meuCarro->trocarMarcha(2);


?>