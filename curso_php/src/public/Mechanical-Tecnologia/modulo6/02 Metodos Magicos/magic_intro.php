<?php

class Titulo {
    private $dt_vencimento;
    private $valor;

    public function __construct($dt_vencimento = null, $valor = 0) {
        $this->dt_vencimento = $dt_vencimento;
        $this->valor = $valor;
        print "Método construtor .... <br>";
    }

    // Getter
    public function __get($propriedade) {
        if ($propriedade == 'valor') {
            return $this->valor * 1.2; // valor com acréscimo de 20%
        }
        print "Tentou acessar a propriedade {$propriedade} <br>";
    }

    // Setter
    public function __set($propriedade, $conteudo) {
        if ($propriedade == 'valor') {
            $this->valor = $conteudo; // define o valor original
        }
    }

    public function setValor ($valor) {

    }

    public function __destruct() {
        print "Método destrutor ..... <br>";
    }
}

// Uso correto
$tit = new Titulo('2025-12-31', 0);

// Define o valor usando __set magic
$tit->valor = 100;

// Retorna o valor com acréscimo de 20% usando __get
print "Valor com acréscimo: " . $tit->valor . "<br>";
print $tit->teste;

unset($tit);
