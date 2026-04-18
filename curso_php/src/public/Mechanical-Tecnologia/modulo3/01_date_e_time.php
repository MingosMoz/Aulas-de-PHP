<?php 

/*A função PHP date() é usada para formatar uma data e/ou hora.

Função Date()
sintaxe
=================
date(format, timestamp)
==================
*format(farmato) Obrigatório. Especifica o formato do carimbo de data/hora
* timestamp/hora Opcional. Especifica um carimbo de data/hora. O padrão é a data e hora atuais


Obter uma data
==============
O parâmetro de format(formato) obrigatório da função date() especifica como formatar a data (ou hora).

Aqui estão alguns caracteres que são comumente usados para datas:

d - Representa o dia do mês (01 a 31)
m - Representa um mês (01 a 12)
Y - Representa um ano (em quatro dígitos)
l ('L' minúsculo) - Representa o dia da semana
Outros caracteres, como "/", "." ou "-" também podem ser inseridos entre os caracteres para adicionar formatação adicional.
*/

// Obter uma data
echo "Hoje e ".date('Y/m/d')."<br>";
echo "Hoje e ".date('Y.m.d')."<br>";
echo "Hoje e ".date('Y-m-d')."<br>";
echo "Hoje e ".date('l')."<br>";

echo "Hoje e ".date('d/m/Y')."<br>";


/* Obter uma tempo(time)
Aqui estão alguns caracteres que são comumente usados para tempos:

H - formato de 24 horas de uma hora (00 a 23)
h - formato de 12 horas de uma hora com zeros à esquerda (01 a 12)
i - Minutos com zeros à esquerda (00 a 59)
s - Segundos com zeros à esquerda (00 a 59)
a - Minúsculas Ante meridiem e Post meridiem (am ou pm)
O exemplo abaixo gera a hora atual no formato especificado:
*/

echo "O tempo eh ".date('h:i:s a');

/* Obtenha seu fuso horário
Se a hora que você retornou do código não estiver correta, provavelmente é porque seu servidor está em outro país ou configurado para um fuso horário diferente.

Portanto, se você precisar que o horário esteja correto de acordo com um local específico, poderá definir o fuso horário que deseja usar.

O exemplo abaixo define o fuso horário como "America/New_York" e, em seguida, exibe a hora atual no formato especificado:
*/

echo "<br>";
echo date_default_timezone_get();
echo " O tempo e " . date('h:i:sa')." <br>";

echo "<br>";
date_default_timezone_set("Europe/Lisbon");
echo date_default_timezone_get();
echo " O tempo e " . date("h:i:sa"). "<br>";

/* Criar uma data com mktime()
O parâmetro opcional timestamp na função date() especifica um timestamp. Se omitido, a data e hora atuais serão usadas (como nos exemplos acima).

A função PHP mktime() retorna o timestamp Unix para uma data. O carimbo de data/hora do Unix contém o número de segundos entre o Unix Epoch (1 de janeiro de 1970 00:00:00 GMT) e a hora especificada.

Sintaxe
mktime(hora, minuto, segundo, mes, dia, ano);

*/

$d = mktime(11,14,54,6,6,2025);
echo "Criado na data seguinte " .date("d/m/Y h:i:s a", $d). "<br>";

/* Crie uma data a partir de uma string com strtotime()
=======================================================
A função PHP strtotime() é usada para converter uma string de data legível por humanos em um timestamp Unix (o número de segundos desde 1º de janeiro de 1970 00:00:00 GMT).
*/
$d = strtotime("10:30pm April 15 2024");
echo "Criado em: " .date("d/m/Y h:i:sa", $d). "<br>";

$d = strtotime("tomorrow");
echo date("d/m/Y h:i:sa", $d). "<br>";

$d = strtotime("next Saturday");
echo date("d/m/Y h:i:sa", $d). "<br>";

$d = strtotime("3+ Months");
echo date("d/m/Y h:i:sa", $d). "<br>";

$d = strtotime("3+ Weeks");
echo date("d/m/Y h:i:sa", $d). "<br>";

// Mais exemplo de datas - retornando os dias de sabado em 6 semanas
$dataInicio = strtotime("Saturday");
$dataFim = strtotime("+6 weeks", $dataInicio);

while($dataInicio < $dataFim){
    echo date("d M", $dataInicio). "<br>";
    $dataInicio = strtotime("+1 week", $dataInicio);
}

echo "<br>";
//O exemplo abaixo gera o numero de dias ate 4 de Outubro
$d1 = strtotime("October 04");
$d2=ceil(($d1-time())/60/60/24);
echo "Existem ".$d2." dias ate 4 de Outubros";





?>