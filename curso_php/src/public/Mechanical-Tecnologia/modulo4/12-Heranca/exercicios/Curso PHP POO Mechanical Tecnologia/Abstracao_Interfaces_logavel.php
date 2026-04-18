<?php

interface Logavel{

    public function log($mensagem);
}

abstract class Dispositivo{
    abstract public function ligar();
    abstract public function desligar();
}

class Smarphone extends Dispositivo implements Logavel{

    private $ligado = false;
    public function ligar()
    {
        $this->ligado = true;
        $this->log("Dispositivo ligado");
    }

    public function desligar()
    {
        $this->ligado = false;
        $this->log("Despositivo deslgado");
    }

    public function log($mensagem){
        echo "[LOG ]". date('Y-m-d H:i:s'). "- $mensagem <br>";
    }
}

$phone = new Smarphone();
$phone->ligar();
$phone->desligar();

?>