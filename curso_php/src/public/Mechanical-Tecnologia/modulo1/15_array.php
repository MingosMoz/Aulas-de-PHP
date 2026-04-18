<?php
// Array
/*
    Array permite armazenamento de dados em uma e unica variavel, isto eh, podemos armazenar
    diversos valores em uma e unica veriavel.

    Tipos de arrary
    *Array indexados - Array com um indice numerico
    *Array associativos - Arrays com chave numeadas
    *Array multidimencionais - Arrays contendo um ou mais arrays

    */

    // Arrays indexados
    $carros = array("Volvo", "BMW", "Toyota");

    echo "Eu gosto".$carros[0].", ".$carros[1].", ".$carros[2].", ";
    echo "<br>";
    echo "<hr>";

    echo count($carros);
    echo "<br>";

    // Usando loop para percorrer Array

    for($x=0; $x < count($carros); $x++){
        echo $carros[$x];
        echo "<br>";
    }

    echo "<br>";

    // Percorendo Array com foreach
    foreach($carros as $key => $carros){
        echo $key ."-".$carros."<br>";
    }

    // Array associativos
    $idade = array("Aiton"=>"21", "Daniel"=>"23", "Gilberto"=>"32");
    echo "O Senhor Aiton tem ".$idade["Aiton"]." anos de idade";

    echo "<br>";
    echo "<br>";

    foreach($idade as $n => $n_idade){
        echo"indice " .$n.", valore do indice ".$n_idade;
        echo "<br>";
    }

    // Array multdimencionais - Array contendo um ou mais arrays
    /*
    A diminsao de um matriz indica o numero de indices necessarios para selecionar um elemento.

    *Para um array bidimincional voce precisa de dois indice para selecionar um elemento
    *Para um matriz tridimencional, voce precisa de tres indices para selecionar um elemento

    */

    $carros_d = array(
        array("Volvo", 22, 18),
        array("BMW", 22, 18),
        array("Toyota", 22, 18),
        array("Land Rover", 22, 18),

    );

    echo "<br>";

    echo "<pre>";
    var_dump($carros_d[0][0]);
    echo "</pr>";
    
    echo $carros_d[0][0]." Em estoque temos ".$carros_d[0][1].", vendidos ".$carros_d[0][2]."<br>";
    echo $carros_d[1][0]." Em estoque temos ".$carros_d[1][1].", vendidos ".$carros_d[1][2]."<br>";
    echo $carros_d[2][0]." Em estoque temos ".$carros_d[2][1].", vendidos ".$carros_d[2][2]."<br>";
    echo $carros_d[3][0]." Em estoque temos ".$carros_d[3][1].", vendidos ".$carros_d[3][2]."<br>";

    for($linha = 0; $linha < 4; $linha++){
        echo "<p><b> Numero da linha $linha </b></p>";

        for($coluna = 0; $coluna < 3; $coluna++){
            echo $carros_d[$linha][$coluna]." ";
        }
    }

    echo "<hr>";

        foreach($carros_d as $key=> $carro){
            echo "<br>Indice $key<b><hr>";
            
        foreach($carro as $key => $value){
            echo $key." - ".$value."<br>";
          
        }
    }

// Shorting Arrays
/*
PHP - funcoes de classificacao para arrays
Neste capitulo, veremos as seguintes funcoes de classificacao de array do PHP:

    sort() - ordena arrays em ordem crescente
    rsort() - classifica arrays em ordem decrescente
    asort() - classificacao arrays associativos em ordem crescente, de acordo com o valor
    ksort() - classificacao arrays associativos em ordem crescente, de acordo com a chave
    arsort() - classificacao arrays associativos em ordem decrescente, de acordo com a o valor
    Krsort() - classificacao arrays associativos em ordem decrescente, de acordo com a o chave
*/

echo "<br>";
$carros_s = array("Volvo", "BMW", "Toyota");
rsort($carros_s);

print_r($carros_s);
echo "<hr>";
$idade = array("Aiton" =>"21", "daniel"=>"23", "Gilberto"=>"29");
krsort($idade);
print_r($idade);

echo "<hr>";
// Funcao comuns para manipular Arrays
$frutas = ["Maca", "Banana", "Laranja"];

// Insercao e remocao
array_push($frutas, "Melancia"); // Adiciona no final
array_pop($frutas); // remove o ultimo
array_unshift($frutas, "uva"); // adiciona no inicio
array_shift($frutas); // remove o primeiro

print_r($frutas);

$a1 = [20, 33, 44, 55, 56];
$a2 = [11, 20, 56];

// Outros uteis
echo "<pre>";
print_r(array_merge($frutas, $carros)); // Junta os arrays
echo "</pre>";

echo "<pre>";
print_r(array_diff($a1,$a2)); // Diferenca entre arrays
echo "</pre>";

echo "<pre>";
print_r(array_keys($frutas)); // retorna as chaves
echo "</pre>";

echo "<pre>";
print_r(array_values($frutas)); // retorna os valores
echo "</pre>";


// Exemplo Pratico
$nomes = ["Ana", "Bruno", "Carlos"];
if(in_array("Bruno", $nomes)){
    echo "Bruno esta na lista!";
}
    ?>