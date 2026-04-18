<?php

/* PHP Tipos de Dados

*As variaveis em php armazenam dados de diferentes tipos, e os diferentes tipos de dados podem 
fazer coisas diferentes.

PHP Suporta os seguintes tipos de dados abaixo
===============================================
*String
*Integer
*Float(valores flotuantes também podem ser chamado de double)
*Boolean
*Array
*Object
*Null
*Resource
*/

// String(Texto)
$texto1 = "Mechanical Tecnologia";
$texto2 = 'Aprenda a fazer do Jeito Certo';

echo $texto1;
echo '<br>';
echo $texto2;
echo '<br>';
var_dump($texto2);
echo '<hr>';

// Integer(inteiro)
$inteiro = 5000;
var_dump($inteiro);

echo '<hr>';

// float(decimal)
$flutuante = 10.40;
var_dump($flutuante);

echo '<hr>';

// Boolean(True or False)
$verdadeiro = true;
$falso = false;

var_dump($verdadeiro);
echo '<hr>';

// Array - Array permite armazenar multiplos valores numa unica variavel
$carros = array("Toyota", "Mazda", "BMW", 40, 50.30, true);
var_dump($carros);
echo '<hr>';
?>

<?php

class Carro{
    public $cor;
    public $modelo;

    public function __construct($cor, $modelo){
        $this->cor =  $cor;
        $this->modelo = $modelo;
    }

    public function mensagem(){
        return "Meu carro é um $this->cor $this->modelo";
    }
}

$meuCarro = new Carro('Branco', "Toyota Vanguard");
echo $meuCarro->mensagem();
echo '<br>';

$meuCarro = new Carro("Cinza", "Auris");
echo $meuCarro->mensagem();
echo '<br>';
var_dump($meuCarro);

echo '<br>';

// Null (Valor Null)

$nul = null;

var_dump($nul);

$declaracao = "";

echo $declaracao;

?>