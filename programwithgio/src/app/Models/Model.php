<?php

declare(strict_types=1);

namespace App\Models;

use App\App;

abstract class Model
{
    protected \PDO $db;

    public function __construct()
    {
        $this->db = App::db()->getConnection();
    }
}