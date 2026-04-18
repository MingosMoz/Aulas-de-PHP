<?php

declare(strict_types=1);

namespace App;

class Config
{
    public array $db;

    public function __construct(array $env)
    {
        $this->db = [
            'driver'    => $env['DB_DRIVER'] ?? 'mysql',
            'host'      => $env['DB_HOST'] ?? '127.0.0.1',
            'port'      => isset($env['DB_PORT']) ? (int) $env['DB_PORT'] : 3306,
            'database'  => $env['DB_DATABASE'] ?? '',
            'username'  => $env['DB_USER'] ?? '',
            'password'  => $env['DB_PASS'] ?? '',
            'charset'   => $env['DB_CHARSET'] ?? 'utf8mb4',
            'collation' => $env['DB_COLLATION'] ?? 'utf8mb4_unicode_ci',
            'prefix'    => $env['DB_PREFIX'] ?? '',
        ];
    }
}