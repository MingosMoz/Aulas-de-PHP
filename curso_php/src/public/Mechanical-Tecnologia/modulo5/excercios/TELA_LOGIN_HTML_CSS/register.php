<?php
require_once 'config.php';

if (isset($_POST['submit'])) {
    $nome       = $_POST['nome'];
    $email      = $_POST['email'];
    $telefone   = $_POST['telefone'];
    $genero     = $_POST['genero'];
    $data_nasc  = $_POST['data_nascimento'];
    $cidade     = $_POST['cidade'];
    $estado     = $_POST['estado'];
    $endereco   = $_POST['endereco'];
    $senha      = $_POST['senha'];

    $sql = "INSERT INTO usuarios (nome, email, telefone, sexo, data_nasc, cidade, estado, endereco, senha)
            VALUES (:nome, :email, :telefone, :sexo, :data_nasc, :cidade, :estado, :endereco, :senha)";

    try {
        $stmt = $conn->prepare($sql);
        $stmt->execute([
            ':nome'      => $nome,
            ':email'     => $email,
            ':telefone'  => $telefone,
            ':sexo'      => $genero,
            ':data_nasc' => $data_nasc,
            ':cidade'    => $cidade,
            ':estado'    => $estado,
            ':endereco'  => $endereco,
            ':senha'     => $senha
        ]);
        // echo "Dados inseridos com sucesso!";
    } catch (PDOException $e) {
        echo "Erro ao inserir dados: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Formulário de Registro</title>
  <style>
    body {
      font-family: Arial, Helvetica, sans-serif;
      background-image: linear-gradient(45deg, cyan, darkblue);
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
      padding: 40px;
      margin: 0;
    }

    .container {
      background-color: rgba(0, 0, 39, 0.9);
      padding: 40px;
      border-radius: 15px;
      color: white;
      display: flex;
      flex-direction: column;
      gap: 20px;
      width: 100%;
      max-width: 320px;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.5);
      margin: 40px;
    }

    input[type="text"],
    input[type="password"],
    input[type="tel"],
    input[type="date"] {
      padding: 12px;
      border: none;
      outline: none;
      font-size: 14px;
      border-radius: 8px;
      width: 100%;
      box-sizing: border-box;
      background-color: #1a1a2e;
      color: white;
    }

    .inputSubmit {
      background-color: dodgerblue;
      border: none;
      padding: 12px;
      width: 100%;
      border-radius: 10px;
      color: white;
      font-size: 15px;
      cursor: pointer;
      transition: background-color 0.3s ease;
      box-sizing: border-box;
    }

    .inputSubmit:hover {
      background-color: deepskyblue;
    }

    form {
      display: flex;
      flex-direction: column;
      align-items: stretch;
      gap: 20px;
    }

    label {
      font-size: 14px;
      color: white;
      margin-bottom: 5px;
    }

    .group {
      display: flex;
      flex-direction: column;
    }

    .radio-group {
      display: flex;
      justify-content: space-between;
      gap: 10px;
      font-size: 14px;
      color: white;
    }

    .radio-group label {
      display: flex;
      align-items: center;
      gap: 6px;
      background-color: rgba(255, 255, 255, 0.05);
      padding: 8px 12px;
      border-radius: 8px;
      cursor: pointer;
    }

    input[type="radio"] {
      accent-color: dodgerblue;
    }

    /* Alinhamento horizontal da data de nascimento */
    .data-nascimento {
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 10px;
    }

    .data-nascimento label {
      white-space: nowrap;
      font-size: 14px;
      color: white;
    }

    .data-nascimento input[type="date"] {
      max-width: 150px;
      background-color: #1a1a2e;
      color: white;
    }
  </style>
</head>
<body>
  <div class="container">
    <form action="register.php" method="POST">
      <div class="group">
        <label for="nome">Nome Completo</label>
        <input type="text" name="nome" id="nome" required />
      </div>

      <div class="group">
        <label for="senha">Senha</label>
        <input type="password" name="senha" id="senha" required />
      </div>

      <div class="group">
        <label for="email">Email</label>
        <input type="text" name="email" id="email" required />
      </div>

      <div class="group">
        <label for="telefone">Telefone</label>
        <input type="tel" name="telefone" id="telefone" required />
      </div>

      <div class="group">
        <label>Sexo</label>
        <div class="radio-group">
          <label><input type="radio" name="genero" value="feminino" required /> Feminino</label>
          <label><input type="radio" name="genero" value="masculino" required /> Masculino</label>
          <label><input type="radio" name="genero" value="outro" required /> Outro</label>
        </div>
      </div>

      <div class="data-nascimento">
        <label for="data_nascimento">Data de Nascimento</label>
        <input type="date" name="data_nascimento" id="data_nascimento" required />
      </div>

      <div class="group">
        <label for="cidade">Cidade</label>
        <input type="text" name="cidade" id="cidade" required />
      </div>

      <div class="group">
        <label for="estado">Estado</label>
        <input type="text" name="estado" id="estado" required />
      </div>

      <div class="group">
        <label for="endereco">Endereço</label>
        <input type="text" name="endereco" id="endereco" required />
      </div>

      <input type="submit" name="submit" value="Enviar" class="inputSubmit" />
    </form>
  </div>
</body>
</html>

