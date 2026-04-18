<?php

require_once 'classes/CSVparser.php';

$csv = new CSVparser('clientes.csv', ';');

// $csv->parse();

// if($csv->parse())
// {

//     echo '<pre>';

//     // var_dump($csv->fetch());
//     // var_dump($csv->fetch());

//     while($row = $csv->fetch())
//     {
//         var_dump($row);
//     }

// }else{
//     echo "Erro ao ler o arquivo";
// }

try {
    $csv->parse();
    echo '<pre>';

    while ($row = $csv->fetch()) {
        print $row['Cliente'].' - ' .$row['Cidade']. "<br>";
    }

} catch (Exception $e) {
    print $e->getMessage();
}