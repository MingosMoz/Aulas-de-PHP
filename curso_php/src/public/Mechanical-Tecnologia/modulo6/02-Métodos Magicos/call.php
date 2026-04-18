<?php

class Titulo
{
    public $codigo, $dt_vencimento, $valor, $juros, $multa;

    // public function __call($method, $values)
    // {
    //     print "Você executou o método $method, ".implode(',',$values);
    // }
    
    public function __call($method, $values)
    {
        return call_user_func($method, get_object_vars($this));
    }
}

$titulo = new Titulo;
$titulo->codigo = 1;
$titulo->dt_vencimento = '2025-09-12';
$titulo->valor = 100;
$titulo->juros = 0.1;
$titulo->multa = 1;

echo '<pre>';
// $titulo->teste1(1,2,3);
$titulo->print_r();
echo "<br>";
print $titulo->count();
echo "<br>";
print $titulo->json_encode();