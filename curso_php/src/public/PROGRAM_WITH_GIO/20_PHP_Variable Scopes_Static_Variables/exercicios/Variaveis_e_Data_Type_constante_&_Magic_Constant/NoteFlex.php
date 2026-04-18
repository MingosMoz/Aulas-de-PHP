<?php

// 1 Entrada de dados
$nomeAluno = "Carlos Mucavele";
$nota1 = 14;
$nota2 = 12;
$nota3 = 16;

// 2 Calculo da media
$media = ($nota1 + $nota2 + $nota3) / 3;

// 3 Avaliacao com if/else
echo "<pre>";
echo "Aluno: $nomeAluno\n";
echo "Media: $media\n";

if ($media >= 18) {
    echo "Desempenho: Excelente\n";
} elseif ($media >= 15) {
    echo "Desempenho: Muito Bom\n";
}elseif ($media >= 10) {
    echo "Desempenho: Satisfatorio\n";
}else {
    echo "Desempenho: Insuficiente\n";
}

// 4 Classicacao com switch
$classe = "";
switch (true) {
    case ($media >= 18);
        $classe = "A";
        break;
    case ($media >= 15);
        $classe = "B";
        break;
    case ($media >= 10);
        $classe = "C";
        break;
    default:
    $classe = "D";
    break;        
}

echo "Classificacao final: $classe\n";
