<?php

class Veiculo {
    public $modelo;
    public $cor;
    public $ano;

    protected function Andar() {
        echo $this->modelo. " com cor ".$this->cor. " de ".$this->ano. " andou";
    }

    public function Parar() {
        echo "Parou";
    }
}

class Carro extends Veiculo {
    public function ligarLimpador () {
        echo "Limpando em 321";
    }

    public function mostrarAcao() {
        $this->Andar();
    }
}

$carro = new Carro();
$carro->modelo = "Toyota Corola";
$carro->cor = "azul";
$carro->ano = 2005;
$carro->mostrarAcao();