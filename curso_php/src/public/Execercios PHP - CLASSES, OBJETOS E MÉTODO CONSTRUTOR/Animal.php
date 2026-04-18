<?php



abstract class Animal {


    public function __construct($_nome)
    {
        $this->nome = $_nome;
    }

    // atributos da classe animal(carateristicas)
    protected $nome;
    public $cor;
    public $raca;

   // metodo (acoes possiveis do meu objecto animal)
   public function dorme() {
    // a seta (->) eh operador de resolucao de escope de objecto
        echo $this->nome  ." esta dormindo. <br>";
   } 

   public function come($_comida) // este metodo recebi um argumento chamado ($_comida)
    {

    echo $this->nome  ." esta comendo " . $_comida ."<br>"; 
   }
}