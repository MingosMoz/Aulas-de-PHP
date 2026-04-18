<?php

/* A Instrucao swhitch eh para verficar varias accoes em diferentes condicoes 
sintaxe 
========
*/


$favorcolor ="red";

switch($favorcolor){
    case "red":
        echo "Your favorite color is red";
        echo "<hr>";
        break;
    case "blue":
        echo "Your favorite color is blue!";
        break;
    case "green":
        echo "Your favorite color is green";
        break;
    default:
    echo "You favorite color is nither red, blue, nor green";  
                  
}

$media ="12";

switch($media){
    case $media >=13.5 AND $media <= 20:
        echo "Dispensado";
        break;
    case $media >=9.5 AND $media < 13.5:
        echo "Admintido";
        break;
    case $media >=0 AND $media < 9.5:
        echo "Excluido";
        break;
    default:
    echo "so e pemitido calcular notas de intervalo de 0 a 20";  
                  
}

?>