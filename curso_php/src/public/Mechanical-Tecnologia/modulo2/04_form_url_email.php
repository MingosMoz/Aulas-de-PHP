<?php

// Declaracao de variaves
$nomeErr = $emailErr = $sexoErr = $comentarioErr = $websiteErr = "";
$nome = $email = $sexo =$comentario = $website = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){
    if(empty($_POST["nome"])){
        $nomeErr = "O campo do nome e Obrigatorio";
    }else{
        $nome = test_input($_POST["nome"]);

        // Verfica se o nome contem somente letras e espacao
        if(!preg_match("/^[a-zA-Z-']*$/", $nome)){
            $nomeErr = "Somente letras e espacos sao permitidos";
        }
    }

     if(empty($_POST["email"])){
        $emailErr = "O campo do email e Obrigatorio";
    }else{
        $email = test_input($_POST["email"]);

        // Verficacao se o endereco do email esta em conformidade
        if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
            $emailErr = "O e-mail inserido eh invalido";
        }
    }

     if(empty($_POST["sexo"])){
        $sexoErr = "O campo do sexo e Obrigatorio";
    }else{
        $sexo = test_input($_POST["sexo"]);
    }

     if(empty($_POST["comentario"])){
        $comentarioErr = "O campo do comentario e Obrigatorio";
    }else{
        $nome = test_input($_POST["comentario"]);
    }

     if(empty($_POST["website"])){
        $websiteErr = "O campo do nome e Obrigatorio";
    }else{
        $website = test_input($_POST["website"]);
    }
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
    <span style="color:brown"><?php echo $nomeErr; ?></span><br>
  E-mail: <input type="text" name="email"> <br>
  <span style="color:brown"><?php echo $emailErr; ?></span><br>
  Website <input type="text" name="website"><br>
  <span style="color:brown"><?php echo $websiteErr; ?></span><br>
  Comentário: <textarea name="comentario" id="" cols="40" rows="5"></textarea>
  <span style="color:brown"><?php echo $comentarioErr; ?></span><br>

  <h2>Radio Buttons</h2>
  <span style="color:brown"><?php echo $sexoErr; ?></span><br>
  Sexo: <input type="radio" name="sexo" value="feminino"> Feminino
   <input type="radio" name="sexo" value="masculino"> Masculino

   <br>
   <input type="submit" value="Enviar">

</body>
</html>