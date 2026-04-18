<?php

class Pessoa {
    const nome = "Mingos";

    public function exibirNome() {
        echo self::nome;
    }
}

class Mingos extends Pessoa {
    const nome = "oliveira";

    public function exibirNome()
    {
        echo parent::nome;
    }
}

$p = new Mingos();
$p->exibirNome();