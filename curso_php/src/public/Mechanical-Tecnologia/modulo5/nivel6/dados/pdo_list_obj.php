<?php

try{
     // Conexão com o banco PostgreSQL
    $conn = new PDO('pgsql:dbname=livro;user=postgres;password=Huretek24!!;host=localhost');
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

     // Consulta à tabela 'famosos'
    $result = $conn->query("SELECT codigo, nome FROM famosos");

    if($result)
    {
        // while($row = $result->fetch(PDO::FETCH_OBJ))
        while ($row = $result->fetchObject())    
        {
            print $row->codigo . '-'. $row->nome. '<br>';
        }
    }
    $conn = null;
}catch(PDOException $e)

{
     // Tratamento de exceção
    print 'Excecao: '.$e->getMessage();
}
