<?php
require_once 'Conexao.php';
require_once 'Mensagem.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['nome'], $_POST['email'], $_POST['mensagem'],)){
    $mensagem = new Mensagem(
        $_POST['nome'],
        $_POST['email'],
        $_POST['mensagem']
    );

    $mensagem->salvar();
    echo "Mensagem salvar com sucesso.";
} else {
    echo "Dados do formulario nao foram enviados corretamente.";
}