<?php
$dados = $_GET;

if($dados['id'])
{
    $conn = pg_connect("host=localhost port=5432 dbname=livro user=postgres password=Huretek24!!");

    $id = (int) $dados['id'];
    $sql = "DELETE FROM pessoa WHERE id = '{$id}'";
    $result = pg_query($conn, $sql);  
   
}

if($result)
{
    print 'Registro Excluido com sucesso';
}else{
    print pg_last_error($conn);
}

pg_close($conn);
?>