<?php
// ===================================================================
// 🟡 Nível Básico
// =====================================================================
//1- Imprima todos os elementos de um array de frutas:
// Print all elements of an array of fruits:
// 👉 Use um foreach para imprimir todos os elementos.
// 👉 Use a foreach to print all elements.
$frutas = ["Maçã", "Banana", "Laranja"];
foreach ($frutas as $frutas) {
    echo $frutas . "<br>";
}

echo "<hr>";


// 2. Adicione uma fruta no final e outra no início do array.
//  Add one fruit at the end and another at the beginning of the array.
//👉 Use array_push e array_unshift.
//👉 Use array_push and array_unshift.
$frutas = ["Maçã", "Banana"];
array_push($frutas, "Pera");

echo '<pre>'; print_r($frutas); echo '</pre>';

echo "<hr>";
//3. Verifique se "Manga" existe no array de frutas.
// Check if "Mango" exists in the fruit array.
// 👉 Use in_array.
$frutas = ["Maçã", "Banana", "Laranja"];
if(in_array("Manga", $frutas)){
    echo "Manga esta na lista de frutas.";
} else {
    echo "Manga nao esta na lista de frutas";
}

echo "<hr>";

//4. Conte quantos elementos existem em um array.
// Count how many elements there are in an array.
// 👉 Use count.
$nomes = ["Carlos", "Maria", "Pedro"];
echo "O array de nomes tem " . count($nomes) . " elementos.";


echo "<hr>";
// ===================================================================
// 🟡 Nível Intermediário
// =====================================================================
// 1-Crie um array associativo com nome, idade e cidade de uma pessoa. Depois, imprima os dados.
// Create an associative array with a person's name, age and city. Then print the data.
$pessoa = ["nome" => "Mingos", "idade" => 33, "cidade" => "Maputo"];
foreach ($pessoa as $key => $value) {
    echo "$key: $value<br>";
}
echo "<hr>";

//2-Ordene um array de números em ordem crescente e depois decrescente.
// Sort an array of numbers in ascending order and then descending order.
// 👉 Use sort e rsort.
$numeros = [5, 2, 9, 1, 3];
sort($numeros); // orden crescente
print_r($numeros); 
rsort($numeros); // orden decrecente
print_r($numeros);

echo "<hr>";
//3- Crie dois arrays de nomes e use array_merge para juntá-los.
// Create two arrays of names and use array_merge to join them

$array1 = ["Gilberto", "Bonifacio"];
$array2 = ["Manhinca", "Pedro"];
$nomes_completos = array_merge($array1, $array2);
print_r($nomes_completos);

echo "<hr>";
//4 - Dado o array abaixo, remova o primeiro e o último elemento:
// Given the array below, remove the first and last element:
// 👉 Use array_shift e array_pop.
$dados = ["A", "B", "C", "D"];
array_shift($dados); // Remove o primeiros
array_pop($dados); // remove o ultmo
print_r($dados);