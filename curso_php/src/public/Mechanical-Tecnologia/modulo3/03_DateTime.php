<?php

// 1- Criando uma instrucao de DateTime
$dataAtual = new DateTime(); // data e hora actual
echo $dataAtual->format("Y-m-d H:i:s");
echo "<br>";
echo date("Y-m-d H:i:s");

echo "<br>";
$dataEspeciafica = new DateTime('2025-06-13 10:00:00');
echo $dataEspeciafica->format('d/m/Y H:i:s');

echo "<br>";
// 2- Modificando datas
$data = new DateTime('2025-06-13');
$data-> modify('+10 days');
echo $data->format('d/m/Y');

echo "<br>";

$data->modify('-1 month');
echo $data->format('d/m/Y');

// 3. Comparando datas
$data1 = new DateTime('2025-06-10');
$data2 = new DateTime('2025-06-15');

if($data1 < $data2){
    echo "data1 eh anterior a data2";
}

echo "<hr>";

// 4. Diferenca entre datas (dateInterval)
$data1 = new DateTime('2025-06-01');
$data2 = new DateTime('2025-06-13');

$intervalo = $data1->diff($data2);
echo $intervalo->days. " dias";

echo "<hr>";
// 5. Adicionado e subtraindo datas
$data = new DateTime('2025-06-13');

// adionando
$data->add(new DateInterval('P1M')); // p = Periodo, 1M = 1 Mes
echo $data->format('d/m/Y');

echo "<br>";
// Subtraindo
$data->sub(new DateInterval('P10D')); // p = Periodo, 1M = 1 Mes
echo $data->format('d/m/Y');

echo "<hr>";

// 6. Formatando datas com format

$data = new DateTime();
echo $data->format('d/m/Y H:i:s');

/*Letra Significado Exemplo
d Dia (com zero) 01–31
m Mês (com zero) 01–12
Y Ano com 4 dígitos 2025
H Hora (24h) 00–23
i Minuto 00–59
s Segundo 00–59
*/

echo "<br>";
// 7. Convertendo para timestamp
$data = new DateTime('2025-06-13');
echo $data->getTimestamp(); // Retorna o timestamp Unix

echo "<hr>";
// 8. Criando de um timestamp
$data = DateTime::createFromFormat('U', 1749795124);
echo $data->format('d/m/Y H:i:s');

?>
