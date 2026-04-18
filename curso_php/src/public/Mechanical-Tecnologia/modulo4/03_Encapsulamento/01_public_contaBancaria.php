<?php

// Encapsulamento (getters e setters)
class ContaBancaria{
    public $saldo = 0; // acessivel  de qualquer lugar

    public function getSaldo(){
        return $this->saldo;
    }
}

$conta = new ContaBancaria();
$conta->saldo = 1330;

echo "Saldo atual: ".$conta->getSaldo();

?>
