<?php
declare(strict_types=1);

namespace App;

use PDO;
use PDOException;

class DB
{
    private PDO $pdo;

    public function __construct(array $config)
    {
        $dsn = sprintf(
            'mysql:host=%s;dbname=%s;charset=utf8mb4',
            $config['host'] ?? 'localhost',
            $config['dbname'] ?? 'programwithgio'
        );

        try {
            $this->pdo = new PDO(
                $dsn,
                $config['user'] ?? 'root',
                $config['pass'] ?? '',
                [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                ]
            );
        } catch (PDOException $e) {
            die('Erro ao conectar ao banco: ' . $e->getMessage());
        }
    }

    public function query(string $sql) { return $this->pdo->query($sql); }
    public function prepare(string $sql) { return $this->pdo->prepare($sql); }
    public function lastInsertId(): string { return $this->pdo->lastInsertId(); }
    public function getConnection(): PDO { return $this->pdo; }
}