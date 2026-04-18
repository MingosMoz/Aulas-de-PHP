<?php

class Connection
{
    private function __construct()
    {
        throw new \Exception('Not implemented');
    }

    public static function open($name)
    {
        if (file_exists("Config/{$name}.ini")) {
            $db = parse_ini_file("Config/{$name}.ini");
        } else {
            throw new \Exception("Arquivo de configuração {$name}.ini não encontrado");
        }

        $user = $db['user'] ?? null;
        $pass = $db['pass'] ?? null;
        $port = $db['port'] ?? null;
        $type = $db['type'] ?? 'mysql';
        $name = $db['name'] ?? null;
        $host = $db['host'] ?? 'localhost';

        switch ($type) {
            case 'pgsql':
                $port = $port ?? '5432';
                $conn = new PDO("pgsql:dbname={$name}; user={$user}; password={$pass}; host={$host}; port={$port}");
                break;

            case 'mysql':
                $port = $port ?? '3306';
                $conn = new PDO("mysql:host={$host};port={$port};dbname={$name}", $user, $pass);
                break;

            case 'sqlite3':
                $conn = new PDO("sqlite:{$name}");
                break;

            default:
                throw new \Exception("Tipo de banco de dados {$type} não suportado");
        }

        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $conn;
    }
}