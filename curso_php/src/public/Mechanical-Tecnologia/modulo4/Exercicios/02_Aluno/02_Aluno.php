<?php
/*

Exercício 3: Classe Aluno com Média e Encapsulamento
Objetivo: Calcular a média do aluno e determinar aprovação.

Descrição:
Crie uma classe Aluno com:
nome (string)
nota1, nota2 (float)

Todos os atributos devem ser privados.
Implemente:
Construtor para os atributos.

Métodos:
calcularMedia()
verificarAprovacao() — retorna "Aprovado" se média >= 6, senão "Reprovado"
getNome()

Exemplo de uso:
php
Copiar
Editar


Exemplo de uso:
$aluno = new Aluno("Carlos", 7.5, 8);
echo $aluno->verificarAprovacao(); // Aprovado

*/

class Aluno{

    // Propriedade privada para aramazenar notas do aluno
    private $nome;
    private $nota1;
    private $nota2;


// constutor para inicializar a media de aluno
    public function __construct($nome, $nota1, $nota2){
        $this->nome = $nome;
        $this->nota1 = $nota1;
        $this->nota2 = $nota2;
    }

// Metodo Função de calculo de Media
    public function calcularMedia(){ 
        return($this->nota1 + $this->nota2) /2;
    }
    public function resultadoFinal() {
        $media = $this->calcularMedia();
        return $media >= 9 ? "Aprovado" : "Reprovado";
    }

}

$aluno = new Aluno("Mingos", 5.0, 7.0);
echo "Media: " .$aluno->calcularMedia() . "\n <br>";
echo "Resultado: " .$aluno->resultadoFinal();

?>