<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20240317000000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Create paiement table';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE paiement (
            id INT AUTO_INCREMENT NOT NULL,
            user_id INT NOT NULL,
            nom_produit VARCHAR(255) NOT NULL,
            prix_unitaire DOUBLE PRECISION NOT NULL,
            quantite INT NOT NULL,
            prix_total DOUBLE PRECISION NOT NULL,
            statut_paiement VARCHAR(50) NOT NULL,
            date_paiement DATETIME NOT NULL,
            INDEX IDX_B1DC7A1EA76ED395 (user_id),
            PRIMARY KEY(id)
        ) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        
        $this->addSql('ALTER TABLE paiement ADD CONSTRAINT FK_B1DC7A1EA76ED395 FOREIGN KEY (user_id) REFERENCES user (id)');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE paiement');
    }
} 