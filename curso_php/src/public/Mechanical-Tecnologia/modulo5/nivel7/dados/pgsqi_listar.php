<?php

$host = 'localhost';
$dbname = 'livro';
$user = 'postgres';
$password = 'Huretek24!!';

$conn = pg_connect("host=$host port=5432 dbname=$dbname user=$user password=$password");

if (!$conn) {
    echo("Erro ao conectar ao banco de dados.");
    exit;
}



$query = 'SELECT codigo, nome FROM famosos';

$result = pg_query($conn, $query);
$i = 1;
if($result)
{
    while($row = pg_fetch_assoc($result))
    {
        // $i = $i++;
        print $i.' ' .$row['codigo'] . ' - '. $row['nome']. '<br>';
        $i = $i + 1;
    }
}

pg_close($conn);