<?php

class Produto
{
    private $data;
    private static $conn;

    public function __get($prop)
    {
        return $this->data[$prop];
    }

    public function __set($prop, $value)
    {
        $this->data[$prop] = $value;
    }

    public static function setConnection(PDO $conn)
    {
        self::$conn = $conn;
    }

}