<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Model;
use PDO;

class User extends Model
{
    public function create(string $email, string $name, bool $isActive = true): int
    {
        $stmt = $this->db->prepare('SELECT id FROM users WHERE email = ?');
        $stmt->execute([$email]);
        $existingUser = $stmt->fetch();

        if ($existingUser) {
            return (int) $existingUser['id'];
        }

        $stmt = $this->db->prepare(
            'INSERT INTO users (email, full_name, is_active, created_at)
             VALUES (?, ?, ?, NOW())'
        );
        $stmt->execute([$email, $name, $isActive]);

        return (int) $this->db->lastInsertId();
    }

    public function findByEmail(string $email): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        return $user ?: null;
    }
}