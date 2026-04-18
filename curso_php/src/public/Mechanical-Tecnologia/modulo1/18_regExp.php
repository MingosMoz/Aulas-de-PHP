<?php

/*
O que é uma Expressão Regular?
Uma expressão regular é uma sequência de caracteres que forma um padrão de pesquisa. Ao pesquisar dados em um texto, você pode usar esse padrão de pesquisa para descrever o que está procurando.

Uma expressão regular pode ser um único caractere ou um padrão mais complicado.

As expressões regulares podem ser usadas para executar todos os tipos de pesquisa de texto e operações de substituição de texto.

Em PHP, expressões regulares são strings compostas por delimitadores, um padrão e modificadores opcionais.

Sintaxe
$exp = "/3dmechanical/i";

Descrição da função
preg_match() Retorna 1 se o padrão foi encontrado na string e 0 se não
preg_match_all() Retorna o número de vezes que o padrão foi encontrado na string, que também pode ser 0
preg_replace() Retorna uma nova string onde os padrões correspondentes foram substituídos por outra string

*/

// Usando preg_match()
// A função preg_match() informará se uma string contém correspondências de um padrão.
$str = "Visita a Mechanical";
$padrao = "/mechanical/i";

echo preg_match($padrao, $str);

echo "<br>";
// Usando o preg_match_all
// A função preg_match_all() informará quantas correspondências foram encontradas para um padrão em uma string.

echo "<br>";

$str = "Aprenda e anda do Jeito Certoa andar";
$padrao =  "/nda/i";
echo preg_match_all($padrao, $str);

echo "<br>";

// Usando o preg_replace
// A função preg_replace() substituirá todas as correspondências do padrão em uma string por outra string.
$str =  "Visite Mechanical Tecnologia";
$padrao = "/tecnologia/i";
echo preg_replace($padrao, "Academia", $str);

?>