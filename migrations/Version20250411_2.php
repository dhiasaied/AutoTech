<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20250411_2 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add marque field to vehicule table';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE vehicule ADD marque VARCHAR(255) DEFAULT NULL');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE vehicule DROP COLUMN marque');
    }
}
