<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Site | MZ</title>
  <style>
    body {
      font-family: Arial, Helvetica, sans-serif;
      background-image: linear-gradient(45deg, cyan, darkblue);
      margin: 0;
      padding: 0;
      color: white;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
      text-align: center;
    }

    .box {
      display: flex;
      gap: 20px;
      background-color: rgba(0, 0, 39, 0.9);
      padding: 30px;
      border-radius: 12px;
      flex-wrap: wrap;
      justify-content: center;
    }

    a {
      text-decoration: none;
      color: white;
      border: 3px solid dodgerblue;
      border-radius: 10px;
      padding: 10px 20px;
      transition: background-color 0.3s ease;
    }

    a:hover {
      background-color: dodgerblue;
    }

    h1, h2 {
      margin: 10px 0;
    }
  </style>
</head>
<body>

  <h1>Inscreva-se aqui</h1>
  <!-- <h2>MingosMoz Ernesto</h2> -->

  <div class="box">
    <a href="login.php">Login</a>
    <a href="register.php">Cadastre-se</a>
  </div>

</body>
</html>
