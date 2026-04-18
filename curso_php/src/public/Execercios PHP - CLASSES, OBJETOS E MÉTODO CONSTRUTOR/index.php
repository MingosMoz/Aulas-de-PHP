<?php

/*
8  classe = planta, da arquitetura
    - atributos = carateristicas
    - metodos = acoes

objeto = casa    

*/
/*include 'Animal.php';

$gato_prof = new Animal("Nicolau");
$gato_prof->come("Wiskas");
$gato_prof ->dorme();

echo "<hr>";

$cachoro_prof = new Animal("Rex");
$cachoro_prof->dorme();
*/

try{

include "Gato.php";

$gato2 = new Gato("Nicolau");
$gato2->come("Sache");
$gato2->dorme();
$gato2->miar();


include "Cachorro.php";
$cao = new Cachoro("Rex");
$cao->come("Racao");
$cao->dorme();
$cao->latir();

} catch(Exception $e) {

    echo $e->getMessage();
}
?>