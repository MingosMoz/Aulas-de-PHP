<?php

class ContaBancaria{
    private $saldo = 0; // Private acessivel apenas na classe que define

    public function depositar($valor){
        if($valor > 0){
            $this->saldo += $valor;
        }
    }

    public function getSaldo(){
        return $this->saldo;
    }
}
$conta = new ContaBancaria();
// $conta->saldo = 1330;
$conta->depositar(1000);

echo "Saldo atual: ".$conta->getSaldo();

// // Definicao da classe ContaBancaria
// class ContaBancaria {

//     // Propriedade privada para armazenar o saldo
//     private $saldo = 0;

//     // construtor para inicializar o saldo com um valor inicial
//     public function __construct($valorInicial) {
//         $this_saldo = $valorInicial;
//     }

//     // Metodo para despositar dinheo na conta
//     public function depositar($quantidade) {
//         if ($quantidade > 0) {
//             $this->saldo += $quantidade;
//         } else {
//             echo "O valor do deposito deve ser mairo que zero. <br>";
//         }
//     }

//     // Metodo para retirar dinherio da conta 
//     public function retirar($quantidade) {
//         if ($quantidade <= $this->saldo) {
//             $this->saldo -= $quantidade;
//         } else {
//         echo "Saldo insuficiente. <br>";
//         }
//     }
//     // Metodo para obter o saldo atual
//     public function getBalance() {
//         return $this->saldo;
//     }

// }

// // Criando uma conta bancaria com saldo inicial de 100 Mts
// $conta = new ContaBancaria(1000);

// $conta->depositar(500); // Deposita 500 mts
// $conta->retirar(200); // Retira 200 mts

// // Exibir o saldo atualizado
// echo "Saldo atual: " .$conta->getBalance() . "Mts";


?>