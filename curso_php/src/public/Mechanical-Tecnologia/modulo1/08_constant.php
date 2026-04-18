<?php
/*Constante sao variaveis excepto que eles quando sao definido nao podem ser 
modificadop

    Constante em php
    * Uma constante tem um identificador (nome) para um simples valor. O valor nao pode ser modificado no script
    * Uma constante valida inicia com uma letra ou undercore (nao colocar o $ antes do nome da constante)
    Note: nao como as variavesis, as constantes sao automaticamente idenficado como globais em todo script(em toda parte do programa)

*/

// Criando uma constante
// para criar uma constante usa a funcao define()
/*
    nome: ESPECIFICA o nome da constante
    valor: Especifica o valor da constante
    case-insensitive: Especifica que o nome da constante pode ser case-insensitive.
    por padrao e falso (false)

*/

// Case-sensitive
define("SAUDAR", "Bem vindo a Mechanica Tecnologia");
echo SAUDAR ;

echo '<hr>';
// Case-insensitive
define("ESCOLA", "Mechanical Tecnologia");
echo ESCOLA;


echo "<br>";
// Constantes com Arrays
define("carros", [
    "Toyota",
    "Mercedes",
    "Mazada",
    "BMW",
]);

echo carros[0];
echo "<hr>";

// Constante sao Globais
// Constantes sao automaticamente Globais quer dizer que podemos usar em quelquer do script (do programa)

define("LOCALIZACAO", " Cidade Maputo Av. Ahmed Sekou Toure");

function meuTeste(){
    echo LOCALIZACAO;
}

meuTeste();


?>