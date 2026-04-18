<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="CSS/form.css">
    <title>Cadastro de Pessoa</title>
</head>
<body>
    <form action="pessoa_save_insert.php" enctype="multipart/form-data" method="post">
        
        <label>Código</label>
        <input type="text" name="id" disabled style="width: 30%;">
        <!-- <input type="text" name="id" readonly style="width: 30%;"> -->

        <label>Nome</label>
        <input type="text" name="nome" style="width: 50%;">

        <label>Endereço</label>
        <input type="text" name="endereco" style="width: 50%;">

        <label>Bairro</label>
        <input type="text" name="bairro" style="width: 25%;">

        <label>Telefone</label>
        <input type="text" name="telefone" style="width: 25%;">

        <label>Email</label>
        <input type="text" name="email" style="width: 25%;">

        <label>Cidade</label>
        <select name="id_cidade" style="width: 25%;">
            <?php
            require_once 'lista_combo_cidade.php';
            print lista_combo_cidade();
            ?>
        </select>

        <br><br>
        <input type="submit" value="Salvar">
    </form>
</body>
</html>