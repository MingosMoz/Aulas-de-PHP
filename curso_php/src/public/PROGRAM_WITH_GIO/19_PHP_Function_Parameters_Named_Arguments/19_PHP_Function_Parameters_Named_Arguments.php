<?php
declare(strict_types=1);
// /** function */

// function foo($x, $y) // $x e $y são parâmetros
// {
//     return $x * $y;
// }

// echo foo(5, 10); // 5 e 10 são argumentos


// // Ativa o modo de tipagem estrita: os tipos devem corresponder exatamente


// Declara a função 'foo' que aceita dois parâmetros do tipo int ou float
function foo(int|float $x, int|float $y): int|float {
    
    // Verifica se $x é par (divisível por 2 sem resto)
    if ($x % 2 === 0) {
        // Se for par, divide $x por 2
        $x /= 2;
    }

    // Retorna o resultado da multiplicação entre $x (possivelmente dividido) e $y
    return $x * $y;
}

// Declara as variáveis com valores específicos
$a = 6.0; // float
$b = 7;   // int

// Chama a função 'foo' com os argumentos $a e $b, imprime o resultado com quebra de linha HTML
echo foo($a, $b) . '<br />'; // Resultado: 3.0 * 7 = 21.0

// Exibe os tipos e valores originais das variáveis (não foram modificadas pela função)
var_dump($a, $b); // float(6) e int(7)