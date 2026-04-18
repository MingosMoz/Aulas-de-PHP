<?php

// Funções de Manipulação de Strings

// strlen() - Retorna o tamanho de uma String

echo "strlen()<br>";
echo strlen("Mechanical");


echo "<hr>";
// str_word_count() - Conta o número de palavras em uma String
echo "str_word_count()<br>";
echo str_word_count("Mechanical Tecnologia");

echo "<hr>";
// strrev() - Retorna o reverso da String
echo "strrev()<br>";
echo strrev("Mechanical Tecnologia");


echo "<hr>";
// strpos() - Pesquisa por um texto em uma String
// Retorna a primeira posição da letra do texto a ser pesquisado. Se não encontrar retorna FALSE
echo "strpos()<br>";
echo strpos("Mechanical Tecnologia", "Tecnologia");

// Nota: numa String o primeiro caracter se encontra na posição 0 e não

echo "<hr>";
// str_replace() - Modifica o texto em uma String
echo "str_replace()<br>";
echo str_replace("Mechanical","Tecnologia", "Aprenda a fazer Mechanical do Jeito Certo");

echo '<br>';

// Fornece: Hll Wrld f PHP
$vowels = array("a", "e", "i", "o", "u", "A", "E", "I", "O", "U");
$onlyconsonants = str_replace($vowels, "", "Hello World of PHP");

var_dump($onlyconsonants);
?>