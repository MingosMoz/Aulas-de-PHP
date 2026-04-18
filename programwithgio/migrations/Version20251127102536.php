<?php

declare(strict_types=1);

namespace Migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\DBAL\Types\Types; // <- usar "Types" em vez de "Type"
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251127102536 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Create users table';
    }

    public function up(Schema $schema): void
    {
        $users = $schema->createTable('users');

        $users->addColumn('id', Types::INTEGER)
            ->setAutoincrement(true);

        // Column name matches the entity mapping ("name") and set length to 100
        $users->addColumn('name', Types::STRING, ['length' => 100]);

        // Created at column (datetime mutable)
        $users->addColumn('created_at', Types::DATETIME_MUTABLE);

        $users->setPrimaryKey(['id']);
    }

    public function down(Schema $schema): void
    {
        $schema->dropTable('users');
    }
}