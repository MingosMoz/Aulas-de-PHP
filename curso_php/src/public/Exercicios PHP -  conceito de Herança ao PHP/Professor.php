<?php

require_once 'Pessoa.php';
class Professor extends Pessoa{

    private $especialdade;
    private $salario;


    public function receberAumento ($aum) {
        $this->salario += $aum;
    }

    public function getEspecialdade () {
        return $this->especialdade;
    }

    public function getSalario () {
        return $this->salario;
    }
    
    public function setEspecialdade($especialdade) {
        $this->especialdade = $especialdade;
    }

    public function setSalario($salario) {
        $this->salario = $salario;
    }
}


?>
