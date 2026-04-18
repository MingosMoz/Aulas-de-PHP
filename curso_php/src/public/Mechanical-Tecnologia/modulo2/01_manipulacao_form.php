<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>01 - Manipulacao de formulario</title>
</head>
<body>
    <h1>POST</h1>
    <form action="Bemvindo_post.php" method="post">
        Nome: <input type="text" name="nome"><br>
        E-mail: <input type="text" name="email"><br>
        <input type="submit">
    </form>

    <h1>GET</h1>
    <form action="Bemvindo_get.php" method="get">
        Nome: <input type="text" name="nome"><br>
        E-mail: <input type="text" name="email"><br>
        <input type="submit">
    </form>
    
</body>
</html>