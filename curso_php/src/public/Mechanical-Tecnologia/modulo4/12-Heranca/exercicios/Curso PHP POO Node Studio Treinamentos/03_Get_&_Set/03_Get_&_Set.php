<?php

class Login {
    private $email;
    private $senha;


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
        if($this->email == "test@test.com" and $this->senha == "123456"):
            echo "Logado com sucesso!";
        else:
            echo "Dados invalidos";
        endif;    
    }

}

$logar = new LOgin();
$logar->setEmail("test()/@test.com");
$logar->setSenha("123456");
$logar->logar();
echo "<br>";
echo $logar->getEmail();