<?php

// Declaração de variaveis

$texto = 'Olá Mundo';
$numero = 5;
$decimal = 10.5;

echo '<hr>';

echo $texto.'<br> Número: '.$numero.' <br> Decimal: '.$decimal;

/*
 	*Uma variavél inicia com o $(cifrão) seguido pelo nome da variavel
 	*O nome da variavél normalmente deve começar com uma letra ou undercore(traço)
 	*O nome de uma variavél não pode começar com um numero.
 	*O nome de uma variavél pode conter somente caracteres alpha-numericos e
     traços(hifem/undercores) Ex:(A-z, 0-9, e _)
 	*Os nomes de variaveis são case-sentive isto é:($idade e $IDADE são duas variaveis diferentes)
 	*Na nomeclatura das variaveis não podemos usar caracteres especiais excepto o undscore

*/

echo '<hr>';

$texto = "Mechanical Tecnologia";

echo 'Eu estou estudando na '.$texto;

echo '<br>';

$soma  = $numero + $decimal;

echo 'A soma dos valores das duas variaveis é: '.$soma;

// /Escopo de Variaveis
/*
	Em PHP podemos declarar variaveis em qualquer parte do programa(Script);
	O escopo de variavel é a parte do programa(Script) onde a variavel é referencia/usada.
	O PHP tem três diferentes escopos de variaveis
		*Local(local)
		*Global(global)
		*Estatico(static)
*/

echo '<hr>';

$x = 5;
$y = 30;

// Função de teste
function testeGlobal($y){
	
	// echo "<p> A variavel x que esta dentro da função é: $y </p>";
	return $y+2;
}

echo testeGlobal($x);


// Função de calculo de Media
function calculoMedia($nota1, $nota2){
	return ($nota1+$nota2)/2;
}

echo 'A media do estudante é: '.calculoMedia(15, 16);
echo  "<p> A varival x que está dentro da função é: $x </p>";
echo '<br>'. $y;

// Escopo Local
echo '<hr>';
function idadeFuncionario(){
	$x = 25;
	echo "O funcionario tem $x anos";
}

idadeFuncionario();

// Usando a palavra chave global dentro da função
echo '<hr>';

$p = 5;
$y =  10;

function calculoPT(){
	global $p,$y;
	$y = $y+$p;
}

calculoPT();

echo $y;

echo '<br>';

// Usando a palavra chave static

/*
	Normalmente quando uma função é completada ou 
	executada, toda informação nas variaveis é deletada. 
	As vezes queremos uma variavel local não deleteda.
	 Porque precisamos usar futuramente 
	Então usaremos a palavra static quando declaramos a 
	tal variavel
*/

function testeEstatico(){

	static $o = 0;
	echo $o.'<br>';
	$o++;
}

testeEstatico();
testeEstatico();
testeEstatico();

?>