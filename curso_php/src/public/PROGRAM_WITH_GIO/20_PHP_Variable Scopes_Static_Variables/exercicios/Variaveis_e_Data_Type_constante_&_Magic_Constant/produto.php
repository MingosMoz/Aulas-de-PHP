<?php

// 1. Variaveis com tipos diferentes de dados
$nomeProduto = 'Teclado Mecanico';
$preco = 45.99;
$quantidade = 3;
$disponivel = true;



// 2 Constante definida de taixa
define('TAXA_IMPOSTO', 0.17);

// 3 Funcao para calcular total com imposto
function calcularTotalComImposto($preco, $quantidade){
    
// 6 Magic constants
echo '<pre>';
echo "Arquivo: " . __FILE__ . "\n";
echo "Linha: " . __LINE__ . "\n";
echo "Funcao: " . __FUNCTION__ . "\n";
    return ($preco * $quantidade) * (1 + TAXA_IMPOSTO);

}

// 4 Calculo


$totalComImposto = calcularTotalComImposto($preco, $quantidade);

// 5 saida formatada
echo '<pre>';
echo "produto: $nomeProduto\n";
echo "Preco unitario: $preco\n";
echo "quantidade: $quantidade\n";
echo "Disponivel: ". ($disponivel ? 'Sim' : 'Nao') . "\n";
echo "Total com imposto (17%): $totalComImposto\n";
