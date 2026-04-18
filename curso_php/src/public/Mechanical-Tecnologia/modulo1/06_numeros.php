<?php
/*
    Numero
    ================================

    o php provem a coersao automatico de tipo de dados

    se voce iniciar uma variavel com o valor inteiro, o tipo de dado da variavel sera automaticamente um inteiro(integer). 
    Assim sendo se voce colocar um valor do tipo string(texto) na mesma variavel, o tipo de dado mudara para string
    
    INTERGER(INTEIRO)
    ================================
 */



$inteiro = 200;
var_dump($inteiro);
var_dump(is_int($inteiro));

echo '<br>',

$inteiro = 20.40;
var_dump(is_int($inteiro));

echo '<br>';

/*
FLOAT(Valor com casa deciamais)
==============
is_float()
is_double() - alias of is_float
*/

$fluatuante = 50.32;
var_dump($fluatuante);
var_dump(is_float($fluatuante));

echo '<br>';
$fluatuante = 502;
var_dump(is_float($fluatuante));

?>