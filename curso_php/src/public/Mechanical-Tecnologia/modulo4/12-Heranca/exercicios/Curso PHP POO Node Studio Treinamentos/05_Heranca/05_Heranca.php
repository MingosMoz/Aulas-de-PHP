<?php
/* Herança é um mecanismo que permite às classes compartilhar atributos e métodos, 
   promovendo a reutilização de código e de comportamentos genéricos. */

   class veiculo {
    public $modelo;
    public $cor;
    public $ano;

    public function Andar()
    {
        echo "Andou";
    }

    public function Parar() 
    {
        echo "Parou";
    }

}

    class Carro extends veiculo{

        public function ligarLimpador (){
            echo "Linpando em 321";
        }

    } 
    


    class Moto extends veiculo{

        public function darGrau () {
            echo "Dando Grau em 321";
        }

    } 


    $carro = new Carro();
    $carro->modelo = "Gol";
    $carro->cor = "Vermelho";
    $carro->ano = 20218;
    $carro->Andar();
    echo "<br>";
    $carro->ligarLimpador();

    echo "<pre>";
    var_dump($carro);
    echo "</pre>";
    
    $moto = new Moto();
    $moto->modelo = "Honda Biz";
    $moto->cor = "Azul";
    $moto->ano = 2017;
    $moto->Parar();
    echo "<br>";
    $moto->darGrau();

    
    echo "<pre>";
    var_dump($moto);
    echo "</pre>";
    

  
