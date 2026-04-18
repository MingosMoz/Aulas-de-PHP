<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="CSS/list.css">
    <title>Listagem de Pessoa</title>
</head>
<body>
    <table>
        <thead>
            <tr>
                <td></td>
                <td></td>
                <td>Id</td>
                <td>nome</td>
                <td>Endereço</td>
                <td>Bairro</td>
                <td>Telefone</td>
            </tr>
        </thead>
        <tbody>
                <?php
            $conn = pg_connect("host=localhost port=5432 dbname=livro user=postgres password=Huretek24!!");

            
            if(!empty($_GET['action']) and ($_GET['action'] == 'delete'))
            {
                $id = (int) $_GET['id'];
                pg_query($conn, "DELETE FROM pessoa WHERE id='{$id}'");
            }

            $result = pg_query($conn, 'SELECT * FROM pessoa ORDER BY id');


            while($row = pg_fetch_assoc($result))
            {
                $id = $row['id'];
                $nome = $row['nome'];
                $endereco = $row['endereco'];
                $bairro = $row['bairro'];
                $telefone = $row['telefone'];
                $email = $row['email'];
                $id_cidade = $row['id_cidade'];

                print '<tr>';
                print "<td><a href='pessoa_form.php?action=edit&id={$id}'><img src='images/edit.svg' style='width:17px'></a></td>";
                print "<td><a href='pessoa_list.php?action=delete&id={$id}'><img src='images/remove.svg' style='width:17px'></a></td>";
                print "<td>{$id}</td>";
                print "<td>{$nome}</td>";
                print "<td>{$endereco}</td>";
                print "<td>{$bairro}</td>";
                print "<td>{$telefone}</td>";
                print '</tr>';
            }
        ?>
        </tbody>
    </table>
    <button onclick="window.location='pessoa_form.php'">
        <img src="images/insert.svg" style="width:17px" alt="">
    </button>
</body>
</html>