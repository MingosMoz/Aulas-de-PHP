<?php

class Professor{
    private $nome;

    public function __construct($nome){
        $this->nome = $nome;
    }

    public function getNome()
    {
        return $this->nome;
    }
}


class Departamento{
    private $nome;
    private $professor = [];

    public function __construct($nome)
    {
        $this->nome = $nome;
    }

    public function adicionarProfessor(Professor $professor){
        $this->professor[] = $professor;
    }

    public function listarProfessores(){
        foreach($this->professor as $professor){
            echo $professor->getNome()."\n";
        }
    }

    public function getDepartamento(){
        return $this->nome;
    }
}

// uso
$professor1 = new Professor("Gilberto Manhinca");
$professor2 = new Professor("Samuel Licengo");

$departamento = new Departamento("Ciencia de Computacao");
$departamento->adicionarProfessor($professor1);
$departamento->adicionarProfessor($professor2);

$departamento->listarProfessores();
$departamento = $departamento->getDepartamento();

echo " Fazem parte do seguinte departamento: {$departamento}. <br> <br>";

unset($departamento);
echo $professor1->getNome();