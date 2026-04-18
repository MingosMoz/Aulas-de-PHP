<?php

class Pessoa
{
    private string $pronome;
    private string $nomeInterno;

    public function __get($prop)
    {
        if ($prop === 'nome') {
            return $this->pronome . ' ' . $this->nomeInterno;
        }
        return null;
    }

    public function __set($prop, $value)
    {
        if ($prop === 'nome') {
            if (strlen($value) === 0) {
                throw new Exception('Nome deve ter conteudo');
            }
            $this->nomeInterno = $value;
        }
    }

    public function __construct(string $pronome, string $nome)
    {
        $this->pronome = $pronome;
        $this->nome = $nome; // chama __set
    }
}

try
{
    $p1 = new Pessoa('Sra.', 'Maria');
    print $p1->nome;

    print "<br>\n";
    $p2 = new Pessoa('Sr.', '');
    print $p2->nome;

}catch(Exception $e)
{
    print $e->getMessage();
}