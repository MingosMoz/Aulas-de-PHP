<?php

// class Conexao{
//     private $host = 'localhost';
//     private $usuario = 'root';
//     private $senha = '';
//     private $banco = 'aula_formulario';
//     public $conn;

//     public function __construct(){
//         $this->conn = new mysqli($this->host, $this->usuario, $this->senha, $this->banco);

//         if ($this->conn->connect_error) {
//             die("erro na conexao: " . $this->conn->connect_error);
//         }
//     }

//     public function fechar() {
//         $this->conn->close();
//     }

// }

class Conexao {
    public static function conectar() {
        return new PDO("mysql:host=localhost; dbname=formulario", "root", "", [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
        ]);
    }
}

?>