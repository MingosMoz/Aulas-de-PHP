<?php

interface FormaGeometrica {
    public function calcularArea(): float;
    public function calcularPerimetro(): float;
}

class Quadrado implements FormaGeometrica {
    private $lado;

    public function __construct(float $lado) {
        $this->lado = $lado;
    }

    public function calcularArea(): float {
        return pow($this->lado, 2);
    }
    
    public function calcularPerimetro(): float {
        return 4 * $this->lado;
    }
}

class Circulo implements FormaGeometrica {
    private $raio;
    const PI = 3.14159;

    public function __construct(float $raio) {
        $this->raio = $raio;
    }
    
    public function calcularArea(): float {
        return self::PI * pow($this->raio, 2);
    }
    
    public function calcularPerimetro(): float {
        return 2 * self::PI * $this->raio;
    }
}

// Testando as implementações
$quadrado = new Quadrado(5);
echo "Área do quadrado: " . $quadrado->calcularArea() . "<br>";
echo "Perímetro do quadrado: " . $quadrado->calcularPerimetro() . "<br>";

$circulo = new Circulo(3);  // Corrigido: estava instanciando Quadrado novamente
echo "Área do círculo: " . $circulo->calcularArea() . "<br>";
echo "Perímetro do círculo: " . $circulo->calcularPerimetro() . "<br>";