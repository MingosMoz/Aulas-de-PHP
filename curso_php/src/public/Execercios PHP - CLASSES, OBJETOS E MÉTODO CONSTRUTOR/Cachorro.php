<?php
include_once "Animal.php";

class Cachoro extends Animal{

    public function latir() {

        echo $this->nome ."esta latindo <br>";
    }


}

?>