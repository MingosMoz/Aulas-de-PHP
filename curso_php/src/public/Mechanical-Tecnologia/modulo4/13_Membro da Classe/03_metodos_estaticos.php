<?php

class Software
{
    private $id;
    private $nome;
    public static $contator;

    public function __construct($nome)
    {
        self::$contator++;
        $this->id = self::$contator;
        $this->nome = $nome;
    }

    public static function getContador()
    {
        return self::$contator;
    }
}

$s1 = new Software('Gimp');
$s2 = new Software('Gnumeric');
$s3 = new Software('Wine');

echo '<pre>';
print_r($s1);
print_r($s2);
print_r($s3);

var_dump(Software::getContador());
echo '</pre>';

print Software::getContador();