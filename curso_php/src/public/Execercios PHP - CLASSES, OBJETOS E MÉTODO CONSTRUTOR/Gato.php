<?php

 include_once "Animal.php";

// o extends estabelece uma heranca entre as classes
class gato extends Animal {

   public function miar() {

    echo $this->nome  ."Esta miando <br><br> <hr> <br>";
   }

}


?>