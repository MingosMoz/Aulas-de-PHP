<?php
/*
Escreve um programa que recebe duas notas de um estudade
*Calcula a media
*O programa deve verficar se o estudante:
    *Dispensa >=13.5 e <= 20
    *Admite >=9.5 e < 13.5
    *exclui >=0 e e < 9.4

*/

/*
write a program that receive two grade from a student
*Calculate an average
*The program must check if the student:
    *dismisses >=13.5 and <=20
    *Admits >=9.5 and <=13.5
    *Excludes >=0 and < 9.4

 */ 

function calcularMedia($nota1, $nota2){ 
$media = ($nota1 + $nota2)/2;

if($nota1 >=0 && $nota1 <=20 && $nota2 >=0 && $nota2 <=20){

    if($media >=13.5 AND $media <= 20){
        echo "Dispensado";
    }elseif($media >=9.5 AND $media < 13.5){
        echo "Admintido";
    }else{
    echo "Excluido";
    }
}else{
    echo "so e pemitido calcular notas de intervalo de 0 a 20";
}
}

echo calcularMedia(21, 16);

?>