<?php

class Login {
    private $email;
    private $senha;
    private $nome;

    public function __construct($email, $senha, $nome)
    {
        $this->nome = $nome;
        $this->setEmail($email);
        $this->setSenha($senha);
    }

    public function getNome() {
        return $this->nome;
    }

    public function getEmail() {
        return $this->email;
    }

    public function setEmail($e) {
        $email = filter_var($e, FILTER_SANITIZE_EMAIL);
        $this->email = $email;
    }

    public function getSenha() {
        return $this->senha;
    }

    public function setSenha($s) {
        $this->senha = $s;
    }

    public function LOgar() {
        if($this->email == "mingosernesto@live.com" and $this->senha == "123456"):
            echo "Logado com sucesso!";
        else:
            echo "Dados invalidos";
        endif;    
    }

}

$logar = new Login("mingosernesto@live.com", "123456", "Domingos Ernesto");
$logar->logar();
echo "<br>";
echo $logar->getNome();
echo "<br>";
echo $logar->getEmail();