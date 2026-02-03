<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20250414085400 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add appointment_date to repair table';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE repair ADD appointment_date DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\'');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE repair DROP appointment_date');
    }
}
