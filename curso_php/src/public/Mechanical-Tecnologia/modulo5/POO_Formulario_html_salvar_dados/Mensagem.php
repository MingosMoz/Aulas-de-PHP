<?php

require_once 'Conexao.php';

class Mensagem {
    private $nome;
    private $email;
    private $mensagem;
    private $data;
    private $hora;
    
    public function __construct($nome, $email, $mensagem) {
        $this->nome = $nome;
        $this->email = $email;
        $this->mensagem = $mensagem;
        $this->data = date('Y-m-d');
        $this->hora = date('H:i:s');
    }

    public function salvar() {
        $pdo = Conexao::conectar();

        // Inserir data 
        $stmtData = $pdo->prepare("INSERT INTO datas (data) VALUES (:data)");
        $stmtData->execute(['data' => $this->data]);
        $data_id = $pdo->lastInsertId();

        // Inserir hora 
        $stmtHora = $pdo->prepare("INSERT INTO horas (hora) VALUES (:hora)");
        $stmtHora->execute(['hora' => $this->hora]);
        $hora_id = $pdo->lastInsertId();

        // Inserir mensagem com os IDs de data e hora
        $sql = "INSERT INTO mensagens (nome, email, mensagem, data_id, hora_id)
                VALUES (:nome, :email, :mensagem, :data_id, :hora_id)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'nome' => $this->nome,
            'email' => $this->email,
            'mensagem' => $this->mensagem,
            'data_id' => $data_id,
            'hora_id' => $hora_id
        ]);        
    }
}