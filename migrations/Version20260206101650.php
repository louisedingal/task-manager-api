<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260206101650 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        // The initial migration (Version20260206093448) already creates the "task" table
        // with the basic columns. This migration upgrades the schema to match the
        // current Task entity by adding the new fields instead of recreating the table.
        $this->addSql('ALTER TABLE task ADD description LONGTEXT DEFAULT NULL, ADD is_completed TINYINT(1) NOT NULL, ADD created_at DATETIME NOT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE task DROP description, DROP is_completed, DROP created_at');
    }
}
