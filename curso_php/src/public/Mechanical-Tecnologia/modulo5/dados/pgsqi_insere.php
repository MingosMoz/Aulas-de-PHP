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

echo "conexao com Postgreskl bem sucedida";

// Criar a tabela se não existir
pg_query($conn, "
    CREATE TABLE IF NOT EXISTS famoso (
        codigo INTEGER PRIMARY KEY,
        nome VARCHAR(100) NOT NULL
    )
");

// Inserir os dados
pg_query($conn, "INSERT INTO famosos (codigo, nome) VALUES (1, 'Erico Verissimo')");
pg_query($conn, "INSERT INTO famosos (codigo, nome) VALUES (2, 'John Lennon')");
pg_query($conn, "INSERT INTO famosos (codigo, nome) VALUES (3, 'Mahatma Gandhi')");
pg_query($conn, "INSERT INTO famosos (codigo, nome) VALUES (4, 'Ayrton Senna')");
pg_query($conn, "INSERT INTO famosos (codigo, nome) VALUES (5, 'Charlie Chaplin')");
pg_query($conn, "INSERT INTO famosos (codigo, nome) VALUES (6, 'Anita Garibaldi')");
pg_query($conn, "INSERT INTO famosos (codigo, nome) VALUES (7, 'Mario Quintana')");

pg_close($conn);
?>