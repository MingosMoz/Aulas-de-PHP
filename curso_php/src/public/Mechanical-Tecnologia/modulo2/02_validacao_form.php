<?php

// Declaracao de variaveis
$nome = $email = $sexo = $comentarios = $website = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $nome = test_input($_POST["nome"]);
    $email = test_input($_POST["email"]);
    $sexo = test_input($_POST["sexo"]);
    $comentarios = test_input($_POST["comentario"]);
    $website = test_input($_POST["website"]);

    echo "$nome <br> $email <br> $sexo <br> $comentarios <br> $website <br>";

}

//funcao que valida os dados do formulario
function test_input($dados){
    $dados = trim($dados);
    $dados = stripslashes($dados);
    $dados = htmlspecialchars($dados);

    return $dados;
}

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>02 - Validação de formularios</title>
</head>
<body>
    <form method="post" action="<?php htmlspecialchars($_SERVER["PHP_SELF"]);?>">

    <h2>Campos de texto</h2>
         Nome: <input type="text" name="nome"> <br>
  E-mail: <input type="text" name="email"> <br>
  Website <input type="text" name="website"><br>
  Comentário: <textarea name="comentario" id="" cols="40" rows="5"></textarea>

  <h2>Radio Buttons</h2>
  Sexo: <input type="radio" name="sexo" value="feminino"> Feminino
   <input type="radio" name="sexo" value="masculino"> Masculino

   <br>
   <input type="submit" value="Enviar">

</body>
</html>