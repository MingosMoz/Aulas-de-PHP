<?php

interface MetodoPagamento {
	public function pagar($valor);
}

class CartaoCredito implements MetodoPagamento {
	public function pagar($valor) {
		echo "Pagamento de $valor MZN com cartao de credito. \n";
	}
}

class Mpesa implements MetodoPagamento {
	public function pagar($valor) {
		echo "Pagamento de $valor MZN com M-pesa. \n";
	}
}

class Criptomoeda implements MetodoPagamento {
	public function pagar($valor) {
		echo "Pagamento de $valor MZN com Criptomoeda . \n";
	}
}

class Caixa {
	private $metodo;

	public function __construct (MetodoPagamento $metodo) {
		$this->metodo = $metodo;
	}
	public function processarPagamento($valor) {
		$this->metodo->pagar($valor);
	}
}

// Testes
$mpesa = new MPesa();
$cartao = new CartaoCredito();
$crypto = new Criptomoeda();

$caixa1 = new Caixa($mpesa);
$caixa1->processarPagamento(1500);

$caixa2 = new Caixa($cartao);
$caixa2->processarPagamento(2000);

$caixa3 = new Caixa($crypto);
$caixa3->processarPagamento(5000);