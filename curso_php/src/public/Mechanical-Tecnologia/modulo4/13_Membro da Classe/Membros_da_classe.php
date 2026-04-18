<?php

/*Tipos de membros de uma classe em PHP:
 Propriedades (Variáveis de Classe)
 *Armazenam dados associados a um objeto.
 *Podem ser public, protected ou private. */

class Pessoa {
    public $nome;          // Propriedade pública
    protected $idade;     // Acessível apenas na classe e herdeiros
    private $cpf;          // Acessível apenas na classe
}

/*Métodos (Funções de Classe)
*Definem o comportamento de um objeto.
*Também podem ser public, protected ou private.*/

class Pessoa {
    public function falar() {
        return "Olá!";
    }

    protected function envelhecer() {
        $this->idade++;
    }

    private function validarCpf() {
        // Lógica de validação
    }
}

/*Constantes de Classe
Valores imutáveis associados à classe (não ao objeto).
Sempre public (a partir do PHP 7.1, podem ser protected ou private).*/
class Matematica {
    const PI = 3.14159265359;
}
echo Matematica::PI; // Acessível sem instanciar

/*Métodos Estáticos e Propriedades Estáticas
*Pertencem à classe, não a uma instância específica.
*Acessados usando ::.*/

class Contador {
    public static $contagem = 0;

    public static function incrementar() {
        self::$contagem++;
    }
}
Contador::incrementar();

/*Resumo:
Propriedades → Armazenam estado do objeto.
Métodos → Definem comportamentos.
Constantes → Valores fixos da classe.
Estáticos → Pertencem à classe, não ao objeto.*/