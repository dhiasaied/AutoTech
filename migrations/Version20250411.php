<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20250411 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Fix user roles';
    }

    public function up(Schema $schema): void
    {
        // Drop existing roles column if it exists
        $this->addSql('ALTER TABLE user DROP COLUMN IF EXISTS roles');
        
        // Add roles column
        $this->addSql('ALTER TABLE user ADD roles JSON NOT NULL');
        
        // Set default roles
        $this->addSql('UPDATE user SET roles = \'["ROLE_USER"]\'');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE user DROP COLUMN roles');
    }
}
