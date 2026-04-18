<?php

function soma($n1, $n2) {
    return $n1 + $n2;
}

function subtracao($n1, $n2) {
    return $n1 - $n2;
}

function multiplicacao($n1, $n2) {
    return $n1 * $n2;
}

function divisao($n1, $n2) {
    if ($n2 == 0) {
        return 'Erro: divisão por zero';
    }
    return $n1 / $n2;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $n1 = (float) $_POST['n1'];
    $n2 = (float) $_POST['n2'];
    $op = $_POST['operacao'];

    switch ($op) {
        case '+': $resultado = soma($n1, $n2); break;
        case '-': $resultado = subtracao($n1, $n2); break;
        case '*': $resultado = multiplicacao($n1, $n2); break;
        case '/': $resultado = divisao($n1, $n2); break;
        default: $resultado = 'Operação inválida';
    }

    echo "<h3>Resultado: $resultado</h3>";
}
?>