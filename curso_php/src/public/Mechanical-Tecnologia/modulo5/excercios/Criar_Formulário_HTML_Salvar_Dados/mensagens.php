<?php
require_once 'config.php';

$senhaSecreta = "123";
$result = null;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $senhadigitada = $_POST['senha'];

    if ($senhadigitada === $senhaSecreta) {
        $sql = "SELECT * FROM mensagens";
        $result = $conn->query($sql);

        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<strong>Nome:</strong> " . htmlspecialchars($row["nome"]) . "<br>";
                echo "<strong>Email:</strong> " . htmlspecialchars($row["email"]) . "<br>";
                echo "<strong>Mensagem:</strong> " . nl2br(htmlspecialchars($row["mensagem"])) . "<br>";
                echo "<strong>Data e Hora:</strong> " . htmlspecialchars($row["data"]) . " às " . htmlspecialchars($row["hora"]) . "<br><hr>";
            }
        } else {
            echo "<p>Nenhuma mensagem encontrada.</p>";
        }
    } else {
        echo "<h1>Senha incorreta!</h1>";
    }
}
?>