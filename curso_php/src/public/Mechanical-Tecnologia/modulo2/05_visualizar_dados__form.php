<?php
$nome = "Gilberto manhica";
$email = "gilbertommanhica@mechanical.co.mz";
$sexo = "masculino";
$comentario = "Aprenda mais";
$website = "http://mechanical.co.mz"; ?>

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
    Nome: <input type="text" name="nome" value="<?php echo $nome; ?>"> <br>
  E-mail: <input type="text" name="email" value="<?php echo $email; ?>"> <br>
  Website <input type="text" name="website" value="<?php echo $website; ?>" ><br>
  Comentário: <textarea name="comentario" id="" cols="40"  rows="5"><?php echo $comentario; ?></textarea>

  <h2>Radio Buttons</h2>
  Sexo: <input type="radio" name="sexo" value="feminino" <?php if(isset($sexo) && $sexo == "feminino"){echo "checked";}?>> Feminino
   <input type="radio" name="sexo" value="masculino" <?php if(isset($sexo) && $sexo == "masculino"){echo "checked";} ?>> Masculino

   <br>
   <input type="submit" value="Enviar">

</body>
</html>