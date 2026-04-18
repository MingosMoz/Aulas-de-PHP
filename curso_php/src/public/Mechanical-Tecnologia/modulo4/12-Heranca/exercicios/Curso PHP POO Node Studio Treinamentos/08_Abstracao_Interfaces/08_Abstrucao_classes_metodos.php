<?php 

abstract class Banco {
    protected $saldo;
    protected $limitesLevantar;
    protected $juros;

    public function setSaldo($s) {
        $this->saldo = $s;
    }

    public function getSaldo() {
        return $this->saldo;
    }

    abstract protected function levantar($s);
    abstract protected function Depositar($d); 
}

class Bci extends Banco {

    public function Levantar($s) {
        $this->saldo -= $s;
        echo "<hr> Levantou: ".$s;
    }

    public function Depositar($d) {
        $this->saldo += $d;
        echo "<hr> Depositou: ".$d;
    }

}

$bci = new Bci();
$bci->setSaldo(1000);
echo "<br> Saldo: " .$bci->getSaldo();
$bci->Levantar(250);
echo "<br> Saldo: " .$bci->getSaldo();
$bci->Depositar(900);
echo "<br> Saldo: " .$bci->getSaldo();
