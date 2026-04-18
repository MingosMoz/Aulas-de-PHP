<?php

/* 
    PHP instrucoes condicionais
    =============================
    instrucoes condicionais (estrutura de decisao) sao usados para deferentes accoes
    baseados em dieferentes condincoes

    Eh muit frequente quenaod voce escrever um codigo, em que voce precisa de fazer varias accoes
    com condicoes deferentes. Voce pode usar instrucoes condicionais para fazer issso.

    if - essa estrutura executa algum codigo se a condicao for verdadeira(true)
    if..else - essa estrutura executa algum codigo se a condicao eh verdadeira(true) e
    outra se a condicao eh falsa(false)
    if....elsif....else - essa extrutura executa difernetes codigo para mais de duas condicoes
    switch - essa estrutura seleciona um de muitos blocos de codigo por executado
    */

    // instrucao if
    /*
    Sintaxe
    ============================
    if(condicao){
        instrucao
        codigo por executar se for verdade
        }

    */
$tempo = date("H");

if($tempo < 20){
    echo "Tenha um bom dia de trabalho";
}
echo "<hr>";

// Instrucao if .... else
/*Sintaze
================
    if(condicao){
    codigo por executar se for verdade
    }else{
    codigo por executar se for falso}

*/

if($tempo < 14){
    echo "Tenha um bom dia de trabalho";
}else{
    echo"Boa noite e descance bem";
}

echo "<hr>";
// Instrucao if.....elseif....else
/*Sintaxe
==============
if(condicao){
    codigo por executar se for verdade
}elseif(condicao){
    codigo por executar se o primeiro for falso e o segundo for verdade
}else{
    codigo por executar se for falso
}

*/

if($tempo < 10){
    echo "bom dia";
}elseif($tempo < 20){
    echo "Tenha um bom dia de Trabalho";
}else{
    echo "Boa noite";
}

?>