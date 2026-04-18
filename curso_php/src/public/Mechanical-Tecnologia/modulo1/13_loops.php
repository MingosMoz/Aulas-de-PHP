<?php

/* PHP LOOPS
====================================
Frequentemente ao escrever o seu codigo, voce pode querer que o mesmo seja executado varias vezes.

os loops sao usados para executar o mesmo bloco de codigo repetidamente, desde que uma determinada condicoa seja verdadeira.

Em PHP, temos os sequentes tipos de loops:
===================================
*while - percorre um bloco de codigo enquento a condicao especifica for verdadeira
*do......while - percorre um bloco de codigo uma vez e, em seguida, repete o loop enquanto a condicao especificada for verdadeira
*for - percorre um bloco de codigo em um numero especificado de vezes
*foreach - percorre um bloco de codigo para cada elemento em uma matriz
*/

/*
    while loop (enquanto)
    sintax
    =====================
    while(condicao se verdade){
        execucao de codigo
        }
*/

$i = 1;
while ($i <= 5){
    echo "Os numeros menores que 5 Sao: $i <br>";
    $i++;
}

/*
    $i = 1; - Inicialize o contador de loops ($i) e define o valor inicial para 1
    $i <= 5 - Condinua o loop enquanto $i for menor ou igual a 5
    $i++; - Aumente o valor do contador de loop em 1 para cada iteracao

*/


/* do while loop (fazer enquanto)
sintax
================================
do{
    execucao de codigo
}while(condicao se verdade)

*/

echo "<hr>";
$i = 0;
do{
    echo "Os numeros menores que 5 sao : $i <br>";
    $i++;
}while($i >= 5);

echo "<hr>";
/* Nota: em um loop do...while a condicao eh testada APOS a excutacao das instrucoes dentro do loop. Isso
significa que o loop do...while executara sua instrucao pelo menos uma vez, mesmo que a condicao seja falsa. Veja exemplo acima.
*/

/* 
    for loop
    sintax
    ==================
    for(init contrador, contador de test, contador de loop
    contador de test: avaliado para cada interacao de loop. se for avaliado como TRUE, o loop continua. se for avaliado como FALSE, o loop termina.
    contador de incrementos: Aumenta o valor do contador de loops)
*/

for($a = 0; $a <= 10; $a++){
    echo "o numero eh: $a <br>";
}

echo "<hr>";

// percorrer um array usando o ciclo for

$carros = array('Mazda', 'Toyota', 'BMW', 'Mercedes');

print_r($carros);
echo "<br>";
echo $carros[0]."<br>";
echo $carros[1]."<br>";
echo $carros[2]."<br>";
echo $carros[3]."<br>";

echo "<hr>";

echo count($carros);
echo "<br>";
for($a = 0; $a < count($carros); $a++){
    echo $carros[$a]."<br>";
}
?>