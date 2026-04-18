<?php

class Funcionario
{
    public $nome;
    public $salario;
    public $departamento;

}

$jose = new Funcionario;
$jose->nome = 'Jose da Silva';
$jose->salario = 'Financeiro';

echo '<pre>';
print_r(get_object_vars($jose));

echo '</pre>';

if(get_object_vars($jose) !=""){
    echo "existe um nome no objecto";
}


