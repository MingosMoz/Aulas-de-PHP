<?php

/*
*No PHP tem duas formas basicas de saida de informação: echo e print.
*echo e print tem a mesma funcionalidade só que tem uma ligeira diferença
As diferenças são pequenas: o echo não returna valor enquanto que o print retorna valor quando for a usar expressões. echo aceita multiplos parâmetros enquanto que o print só pode receber um argumento. echo é muito rápido que o print.

*/


// Instrução echo
// A instrução echo pode ser usado com ou sem parenteses: echo ou echo();
// Exmplo:

// Saida do Texto

echo "<h2?>PHP é muito bom</h2>";
echo "Mechanical Tecnologia <br>";
echo "Aprenda a programar com PHP do Jeito Certo <br>";
echo "PHP", "JavaScript", "Angular", "React", "MySQL<br>";

// Saida de variaveis
$txt1 = "Aprendendo PHP<br>";
$txt2 = "Mechanical Tecnologia<br>";
$x = 5;
$y = 4;

echo "<h2>$txt1</h2>";
echo "Estude PHP na $txt2 <br>";
echo $x + $y;

echo '<hr>';

// Instrução print
// A instrução print pode ser usado com ou sem parenteses: print ou print();
// Exemplo:

// Saida de Texto
print "<h2> PHP é muito bom </h2>";
print "Mechanical Tecnologia </br>";
print "Aprenda a programar com PHP do Jeito Certo <br>";

// Saida de variaveis
$txt1 =  "Aprendo PHP";
$txt2 = "Mechanical Tecnologia";
$x = 5;
$y = 4;

print "<h2>$txt1</h2>";
print "Estude PHP na $txt2 <br>";
print $x + $y;

// Diferença entre aspas duplas e simples
// As aspas duplas permitem incluir variaveis de saida enquanto que as simples não
echo '<hr>';
// Exemplo:
	$nome = "Gilberto";
	$apelido ="Manhiça";

	// Aspas duplas
	echo "O nome é $nome e o é $apelido <br>";

	// As simples
	echo 'O nome é '.$nome.' e o é '.$apelido;

?>