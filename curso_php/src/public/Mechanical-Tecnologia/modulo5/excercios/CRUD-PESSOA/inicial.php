<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro pessoa</title>
    <link rel="stylesheet" href="estilo.css">
</head>
<body>
    <selection  id="esquerda">
        <form>
            <h2>CADASTAR PESSOA</h2>
            <label for="nome">Nome</label>
            <input type="text" name="nome" id="nome">
            <label for="telefone">Telefone</label>
            <input type="text" name="telefone" id="telefone">
            <label for="email">Email</label>
            <input type="text" name="email" id="email">
            <input type="submit" value="Cadastrar">
        </form>
    </selection>
    <selection  id="direita">
            <table>
                <tr>
                    <td>Nome</td>
                    <td>Telefone</td>
                    <td colspan="2">Email</td>
                </tr>
                <tr>
                    <td>Maria</td>
                    <td>860561797</td>
                    <td>mingos@gmail.com</td>
                    <td><a href="">Editar</a><a href="">Excluir</a></td>
                </tr>
            </table>
    </selection>
    
</body>
</html>