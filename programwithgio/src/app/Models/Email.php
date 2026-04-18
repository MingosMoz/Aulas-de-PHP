<?php

use Symfony\Component\Mime\Address;
use PDO;

enum EmailStatus: int
{
    case Queue = 0;
    case Sent = 1;
    case Failed = 2;
}

class Model
{
    protected PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }
}

class EmailModel extends Model
{
    public function queue(
        Address $to,
        Address $from,
        string $subject,
        string $html,
        string $text,
        $meta = null
    ): void {
        $stmt = $this->db->prepare(
            'INSERT INTO emails (subject, status, html_body, text_body, meta, created_at)
             VALUES (?, ?, ?, ?, ?, NOW())'
        );

        $to = $to->toString();
        $from = $from->toString();

        $stmt->execute([
            $subject,
            EmailStatus::Queue->value,
            $html,
            $text,
            $meta
        ]);
    }

    public function getEmailsByStatus(EmailStatus $status): array
    {
        $stmt = $this->db->prepare(
            'SELECT * FROM emails WHERE status = ? ORDER BY created_at DESC'
        );

        $stmt->execute([$status->value]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}