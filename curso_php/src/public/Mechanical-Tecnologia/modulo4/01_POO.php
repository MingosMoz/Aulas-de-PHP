<?php
/*🧭 O Que é Programação Orientada a Objetos (POO)?
É um paradigma de programação baseado no conceito de "objetos", que combinam dados (atributos) e comportamentos (métodos).
Ela modela o software de forma semelhante ao mundo real.

🧱 Pilares da POO
Encapsulamento – Ocultar a complexidade e proteger os dados.

Herança – Reutilizar código compartilhando atributos e métodos.

Polimorfismo – Métodos com o mesmo nome se comportam de maneira diferente em classes diferentes.

Abstração – Focar no que um objeto faz, e não em como ele faz.

*/

class Pessoa{
    public $nome;
    public $idade;

    public function apresenta(){
        echo "Ola, meu nome eh $this->nome e tenho $this->idade anos.";
    }
}

$pessoa_1 = new Pessoa();
$pessoa_1->nome = "Domingos Ernesto";
$pessoa_1->idade = 32;
$pessoa_1->apresenta();

echo "<br>";
var_dump($pessoa_1);



?>