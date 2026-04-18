<?php


class Veiculo
{
    public $marca;
    public $modelo;

    public function __construct($marca, $modelo)
    {
        $this->marca = $marca;
        $this->modelo = $modelo;
        
    }

    public function mostrarDetailhes(){
        echo "Marca: {$this->marca}, Modelo: {$this->modelo}";
    }
}


class Carro extends Veiculo{

    public $portas;

    public function __construct($marca, $modelo, $portas)
    {
        parent::__construct($marca, $modelo);
        $this->portas = $portas;
    }

    public function mostrarDetailhes()
    {
        parent::mostrarDetailhes();
        echo ", Portas: {$this->portas}";
    }
}

$meuCarro = new Carro("Toyota", "Corolla Auris", 4);
$meuCarro->mostrarDetailhes();

?>