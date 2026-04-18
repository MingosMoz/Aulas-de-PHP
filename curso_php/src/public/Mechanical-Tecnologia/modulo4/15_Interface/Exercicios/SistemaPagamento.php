<?php

interface MetodoPagamento {
    public function processarPagamento(float $valor): bool;
    public function verificarDisponibilidade(): bool;
}

class CartaoCredito implements MetodoPagamento {
    public function processarPagamento(float $valor): bool {
        echo "Processando pagamento de MZN $valor via Cartão de crédito <br>";
        return true;
    }
    
    public function verificarDisponibilidade(): bool {
        echo "Verificando disponibilidade do Cartão de crédito <br>";
        return true;
    }
}

class Pix implements MetodoPagamento {
    public function processarPagamento(float $valor): bool {
        echo "Processando pagamento de MZN $valor via PIX <br>";
        return true;
    }
    
    public function verificarDisponibilidade(): bool {
        echo "Verificando disponibilidade do PIX <br>";
        return true;
    }
}

class BoletoBancario implements MetodoPagamento {
    public function processarPagamento(float $valor): bool {
        echo "Processando pagamento de MZN $valor via Boleto Bancário <br>";
        return true;
    }
    
    public function verificarDisponibilidade(): bool {
        echo "Verificando disponibilidade do Boleto Bancário <br>";
        return true;
    }
}

// Testando as implementações
$pagamentos = [
    new CartaoCredito(),
    new Pix(),
    new BoletoBancario()
];

foreach ($pagamentos as $metodo) {
    if ($metodo->verificarDisponibilidade()) {
        $metodo->processarPagamento(100.50);
    }
    echo "<br>";
}