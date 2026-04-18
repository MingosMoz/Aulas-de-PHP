<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="CSS/form.css">
    <title>Editar Pessoa</title>
</head>
<body>

<?php
    if(!empty($_GET['id']))
    {
        $conn = pg_connect("host=localhost port=5432 dbname=livro user=postgres password=Huretek24!!");
        $id = (int) $_GET['id'];
        $result = pg_query($conn, "SELECT * FROM pessoa where id = '{$id}'");
        $row = pg_fetch_assoc($result);

                $id          = $row['id'];
                $nome        = $row['nome'];
                $endereco    = $row['endereco'];
                $bairro      = $row['bairro'];
                $telefone    = $row['telefone'];
                $email       = $row['email'];
                $id_cidade   = $row['id_cidade'];

    }

?>
    <form action="pessoa_save_update.php" enctype="multipart/form-data" method="post">
        
        <label>Código</label>
        <input type="text" name="id" readonly="1" style="width: 30%;" value="<?=$id?>">

        <label>Nome</label>
        <input type="text" name="nome" style="width: 50%;" value="<?=$nome?>">

        <label>Endereço</label>
        <input type="text" name="endereco" style="width: 50%;" value="<?=$endereco?>">

        <label>Bairro</label>
        <input type="text" name="bairro" style="width: 25%;" value="<?=$bairro?>">

        <label>Telefone</label>
        <input type="text" name="telefone" style="width: 25%;" value="<?=$telefone?>">

        <label>Email</label>
        <input type="text" name="email" style="width: 25%;" value="<?=$email?>">

        <label>Cidade</label>
        <select name="id_cidade" style="width: 25%;">
            <?php
                require_once 'lista_combo_cidade.php';
                print lista_combo_cidade($id_cidade);
            ?>
        </select>

        <br><br>
        <input type="submit" value="Salvar">
    </form>
</body>
</html>