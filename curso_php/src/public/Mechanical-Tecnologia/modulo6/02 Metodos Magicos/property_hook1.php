<?php

class Pessoa
{
    private string $nome;

    public function __set($name, $value)
    {
        if ($name === 'nome') {
            if (strlen($value) === 0) {
                throw new Exception('Nome deve ter conteudo');
            }
            $this->nome = $value;
        }
    }

    public function __get($name)
    {
        if ($name === 'nome') {
            return $this->nome;
        }
        return null;
    }

    public function __construct(string $nome)
    {
        $this->nome = $nome; // Isso chama __set automaticamente
    }
}

try
{
    $p1 = new Pessoa('Maria');
    print $p1->nome;

    print "<br>\n";
    $p2 = new Pessoa('');
    print $p2->nome;

}catch(Exception $e)
{
    print $e->getMessage();
}