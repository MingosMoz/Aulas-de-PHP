<?php

// Ocorrencia anormal que afecta o funcionamento da aplicacao
// Exception eh a classe base para todas Exceptions
// message, code, file, line

class Newsletter {

        public function cadastrarEmail($email) {

            if(!filter_var($email, FILTER_VALIDATE_EMAIL)):
                throw new Exception("Este email eh envalido", 125);
            else:
                echo "email cadrado com sucesso!";
            endif;    
        }
}

$newsletter = new Newsletter();

try {
    $newsletter->cadastrarEmail("contacto@");

} catch(Exception $e) {
    echo "Mensagem: ".$e->getMessage(). "<br>";
    echo "Codigo: ".$e->getCode(). "<br>";
    echo "Line: ".$e->getLine(). "<br>";
    echo "Arquivo: " .$e->getFile(). "<br>";
   
}