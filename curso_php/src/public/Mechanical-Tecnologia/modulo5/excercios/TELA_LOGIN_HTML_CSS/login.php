<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Tela de Login</title>
</head>
<body>
    
   
    <div class="container">
         <!-- <a href="PaginaInicial.php">Voltar</a> -->
    <form action="testLogin.php" method="POST">
    <h1>Login</h1>

  <input type="email" name="email" placeholder="Email" required>
  <input type="password" name="senha" placeholder="Senha" required>

  <input class="inputSubmit" type="submit" name="submit" value="Enviar">
</form>

    </div>
</body>
</html>


