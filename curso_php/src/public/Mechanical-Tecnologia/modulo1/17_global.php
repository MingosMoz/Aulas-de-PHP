<?php

/*
 Variáveis Globais PHP - Superglobais
 Algumas variáveis predefinidas em PHP são "superglobais", o que significa que estão sempre acessíveis, independentemente do escopo - e você pode acessá-las de qualquer função, classe ou arquivo sem precisar fazer nada de especial.

 As variáveis superglobais do PHP são:

 $GLOBALS
 $_SERVER
 $_REQUEST
 $_POST
 $_GET
 $_FILES
 $_ENV
 $_COOKIE
 $_SESSION
*/

$x = 75;
$y = 25;
function adicao(){
    $GLOBALS['z'] = $GLOBALS['x'] + $GLOBALS['y'];
}

adicao();
echo $z;

echo "<br>";


// $_SERVER e uma variavel super global do PHP que contem informcoes sobre cabecalho, caminhos e localizacao de script.

echo $_SERVER['PHP_SELF'];
echo "<br>";

echo $_SERVER['SERVER_NAME'];
echo "<br>";

echo $_SERVER['HTTP_REFERER'];
echo "<br>";

echo $_SERVER['HTTP_HOST'];
echo "<br>";

echo $_SERVER['HTTP_USER_AGENT'];
echo "<br>";

echo $_SERVER['SCRIPT_NAME'];
echo "<br>";

?>

<br><br>
<html>
    <body>
        <form method="post"action="<?php echo $_SERVER['PHP_SELF'];?>">
            Nome: <input type="text" name="fname">
            <input type="submit">
        </form>

        <a href="test_get.php?subject=PHP&web=Mechanical">Test $GET</a>
        <br>


    </body>
</html>

<?php

$nome ="";
if(isset($_POST['fname'])){
    $nome = $_POST['fname'];
    echo $nome;
}