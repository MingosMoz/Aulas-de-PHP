<?php 

// Exercicio 1: Mostra a data e hora atual formatada

$dataAtual = new DateTime();
echo $dataAtual->format('d/m/Y, H:i:s');

echo "<hr>";

// Exercico 2 Somar 30 dias a uma data especifica
$data = new DateTime('2025-06-13');
$data->add(new DateInterval('P30D'));
echo $data->format('d/m/Y');

echo "<hr>";
// Excericio 3: Verficar se uma data eh anterior a data atual
$dataEvento = new DateTime('2024-12-5');
$dataAtual = new DateTime();

if($dataEvento < $dataAtual){
    echo "A data ja passou.";
}else{
    echo "A data ainda esta por vir";
}

echo "<hr>";
// Exercicio 4: Calcular quantos dias faltam para um evento
$hoje = new DateTime();
$fimAno = new DateTime('2025-12-31');

$intervalo = $hoje->diff($fimAno);
echo "Faltam ".$intervalo->days. " dias para o fim do ano";

// Excercio 5: cria uma funcao que recebe uma data e retorna o dia da semana
function diaSemana($dataStr){
    $data = new DateTime($dataStr);
    return $data->format('l'); // retorna o nome dp dia em ingles
}

echo diaSemana('2025-06-13');

echo "<hr>";

function diaSemanaPt($dataStr){
    $diaSemana = ['Domingo', 'Segunda-Feira', 'Terca-Feira', 'Quarta-Feira','Quinta-Feira', 'Sexta-Feira', 'Sabado'];
    $data = new DateTime($dataStr);

    return $diaSemana[$data->format('w')]; // retorna o nome do dia em ingles
}
echo diaSemanaPt('2025-06-16');


echo "<hr>";

// Calcula quantos dias uteis (Segunda a sext) existem entre duas datas
function diasUteis($inico, $fim){
    $inicio = new DateTime($inico);
    $fim = new DateTime($fim);
    $fim->modify(' +1 day');

    $dias = 0;
    $intervalo = new DateInterval('P1D');
    $periodo = new DatePeriod($inicio, $intervalo, $fim);

    foreach($periodo as $data){
        if($data->format('N') < 6) { //1-5 (segunda a sexta)}
            $dias++;
    }
}

return $dias;

}

echo diasUteis('2023-06-08', '2023-06-14');

?>