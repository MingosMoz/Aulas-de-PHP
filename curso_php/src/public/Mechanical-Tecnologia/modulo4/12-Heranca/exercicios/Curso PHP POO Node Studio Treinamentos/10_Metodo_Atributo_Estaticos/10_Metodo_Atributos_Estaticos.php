 <?php

 class Login {

    public static $user;

    public static function verficaLogin() {
        echo "O usuarios ". self::$user. " esta logado";
        
    }

    public function sairSistema() {
        echo "O usuario deslogado";
    }
 }


//  login::$user = "Admin";

//  login::verficaLogin();

 $login = new Login();
 $login->sairSistema();