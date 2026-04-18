<?php
// Exercício 1: Data Atual
// Escreva um script que exiba a data atual no formato:
// "Hoje é dia [DIA] do mês [MÊS] do ano [ANO]."
// Exemplo: Hoje é dia 06 do mês 06 do ano 2024.

$dia = date('d');
$mes = date('m');
$ano = date('y');

// Segunda solucao
$data = explode("/", date("Y/m/d"));

echo "<h4>Primeira Solucao</h4>";
echo "Hoje eh o dia $dia do mes $mes do ano $ano. <br>";

echo "<h4>Segunda Solucao</h4>";
echo "Hoje eh o dia $data[2] do mes $data[1] do ano $data[0]. <br>";
// Exercício 2: Diferença Entre Datas
// Calcule quantos dias faltam para o Natal (25 de dezembro) a partir da data atual.

echo "<br>";
//O exemplo abaixo gera o numero de dias ate 25 de Dezembro
$d1 = strtotime("December 25");
$d2=ceil(($d1-time())/60/60/24);
echo "Faltam ".$d2." dias para o Natal";

// Exercício 3: Adicionar Dias a uma Data
// Dada uma data específica (ex: 15/03/2023), adicione 10 dias e exiba o resultado no formato d/m/Y.

echo "<br>";
$d = strtotime("+10 day");

echo "<br>";
echo date("d/m/Y", $d). "<br>";



// Exercício 4: Validar uma Data
// Crie uma função que verifique se uma data (no formato dd/mm/aaaa) é válida.


function verficarData($data){

    $partes = explode("/", $data);

    if(count($partes) !=3) return false;
    
    return checkdate($partes[1], $partes[0], $partes[2]);
}
echo verficarData('8/10/2025') ? "valido" : "Nao Valido";
echo "<hr>";

function verficarData2($data){
    $partes = explode("/", $data);

    if(count($partes) != 3){
        return false;
    } else{
        return checkdate($partes[1], $partes[0], $partes[2]);
    }
}
$data = verficarData2("18/19/2025");
if($data){
    echo "Validade";
}else{
    echo "invalido";
}
    
echo "<br>";
echo "<hr>";
// Exercício 5: Dia da Semana
// Dada uma data (ex: 30/05/2024), determine qual é o dia da semana (ex: "Quinta-feira").

//sincronizar o servidor
date_default_timezone_set('Africa/Maputo');

//Obter a data atual
$dataAtual = new DateTime();

// Formatar a data para exibir "d/m/Y"
$dataFormatada = $dataAtual ->format('d/m/Y');

$dia_Semana_Pt = Array(

    'Sunday' => 'Domingos',
    'Monday' => 'Segunda-Feira',
    'Tuesday' => 'Terca-Feira',
    'Wednesday' => 'Quarta-Feira',
    'Thursday' => 'Quinta-Feira',
    'Friday' => 'Sexta-Feira',
    'Saturday' => 'Sabado',
);

// Obter os dias da semana em ingles

$dia_Semana_Eg = $dataAtual->format('l');

// Obter os dias da semana em Pt

$dia_semana = $dia_Semana_Pt[$dia_Semana_Eg];

// Obter horario local
$horario_local = date('H:i:s');

echo "Hoje eh: " .$dataFormatada. "<br>";
echo "Agora sao: " .$horario_local. "<br>";
echo "O dia da semana eh: " .$dia_semana. "<br>";

echo "<br>";
echo "<hr>";


// Exercício 6: Comparação de Datas
// Verifique se uma data (20/10/2023) é anterior, posterior ou igual à data atual.
// Criando um objeto DateTime para a data inicial

function compararData($data) {
    $data_Inicial = new DateTime($data);
    $dataAtual = new DateTime();
    
    $data_Inicial = $data_Inicial->format("d-m-Y");
    $dataAtual = $dataAtual->format("d-m-Y");

    // Comparação das datas
    if ($data_Inicial < $dataAtual) {
        return "A data $data_Inicial é anterior à data atual.";
    } elseif ($data_Inicial > $dataAtual) {
        return "A data $data_Inicial é posterior à data atual.";
    } else {
        return "A data $data_Inicial é igual à data atual.";
    }
}
echo compararData("2025-06-07");

echo "<br>";
echo "<hr>";


// Exercício 7: Formatar Data em Inglês
// Converta a data 15/03/2023 para o formato March 15, 2023.

$convert = new DateTime("2023/03/15");
echo $convert->format("F d, Y");


echo "<br>";
echo "<hr>";

// Exercício 8: Calcular Idade
// Dada uma data de nascimento (ex: 10/09/1995), calcule a idade atual
function calcularIdade($dataNascimento){
    $data_Nascimento = new DateTime($dataNascimento);
    $data_atual = new DateTime();

    return $data_Nascimento->diff($data_atual)->y;
}
echo "A idade actual é: " . calcularIdade("1989-08-12") . " anos.";


// Exercício 9: Listar Próximos 7 Dias
// Exiba uma lista dos próximos 7 dias a partir de hoje, no formato Dia da semana, dd/mm/aaaa.

// Exercício 10: Fuso Horário
// Defina o fuso horário para America/Sao_Paulo e exiba a hora atual.

// Bônus: Datas em Português
// Crie uma função que exiba a data por extenso em português.
// Exemplo:

// *30 de Maio de 2024*

?>