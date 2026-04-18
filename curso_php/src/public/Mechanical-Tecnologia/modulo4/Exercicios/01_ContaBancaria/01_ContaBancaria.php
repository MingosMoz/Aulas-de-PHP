<?php
/*Objetivo: Criar uma classe com propriedades privadas e métodos públicos para acessar e modificar os dados.

Descrição:
Crie uma classe chamada ContaBancaria com os seguintes atributos:
titular (string)
saldo (float)

Esses atributos devem ser privados. Adicione:
Um construtor para inicializar titular e saldo.

Métodos públicos:
depositar($valor)
sacar($valor)
getSaldo()
getTitular()
*/

// class ContaBancaria



// Definicao da classe ContaBancaria
class ContaBancaria {

    // Propriedade privada para armazenar o saldo
    private $titular;
    private $saldo;


    // construtor para inicializar o saldo com um valor inicial
    public function __construct($titular, $saldo) {
        $this->titular = $titular;
        $this->saldo = $saldo;
         
    }

    // Metodo para despositar dinheo na conta
    public function depositar($valor) {
      $this->saldo += $valor;
    }

    // Metodo para retirar dinherio da conta 
    public function retirar($valor) {
        if ($valor <= $this->saldo) {
            $this->saldo -= $valor;
        } else {
        echo "Saldo insuficiente. <br>";
        }
    }
    // Metodo para obter o saldo atual
    public function getSaldo() {
        return $this->saldo;
    }

        // Metodo para obter o Titular atual
    public function getTitular() {
        return $this->titular;
    }

}

// Criando uma conta bancaria com saldo inicial de 50000 Mts
$titular = new ContaBancaria("Mingos Ernesto", 50000);
$titular->getTitular();
$titular->getSaldo();

echo "O titular eh {$titular->getTitular()} tem o saldo de {$titular->getSaldo()} <br>";
$deposito = 3000;
$titular->depositar($deposito);


echo "Apos o deposito $deposito o saldo actual eh {$titular->getSaldo()}<br>";

$titular->retirar(15000);

echo "Apos o levantamento, o saldo actual eh {$titular->getSaldo()}<br>";

?>