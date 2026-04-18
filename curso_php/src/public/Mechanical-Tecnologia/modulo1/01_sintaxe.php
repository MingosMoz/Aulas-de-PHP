<?php
    // O codigo PHP é introduzido entre esses dois pontos
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>02 - Sintaxe</title>
</head>
<body>
    <h1><?php echo 'Aprenda a fazer do Jeito Cerrto!';?></h1>
    <?php echo '<h2> Estou aprendendo certamente</h2>';?>

    <h2>PHP CASE Sensitivity(É sensível ao tipo de caracter)</h2>

    <?php 
        ECHO 'Olá Mundo <br>';
        echo 'Olá Mundo <br>';
        EcHo 'Olá Mundo <br>';
    ?>

    <?php 
        $cor = 'Vermelho';

        echo "A cor do meu carro $cor <br>";
        echo 'A cor do meu carro'.$COR."<br>";
        echo 'A cor do meu carro'.$cOR."<br>";
    ?>
</body>
</html>
