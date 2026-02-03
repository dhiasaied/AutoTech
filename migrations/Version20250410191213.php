<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250410191213 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Update paiement table structure';
    }

    public function up(Schema $schema): void
    {
        // First, update the datetime column with a valid default value
        $this->addSql('UPDATE paiement SET date_paiement = NOW() WHERE date_paiement = "0000-00-00 00:00:00" OR date_paiement IS NULL');
        
        // Then rename the columns
        $this->addSql('ALTER TABLE paiement 
            CHANGE nom_produit name VARCHAR(255) NOT NULL,
            CHANGE prix_unitaire price DOUBLE PRECISION NOT NULL,
            CHANGE quantite quantity INT NOT NULL,
            CHANGE prix_total total_price DOUBLE PRECISION NOT NULL,
            CHANGE statut_paiement payment_status VARCHAR(50) NOT NULL,
            CHANGE date_paiement created_at DATETIME NOT NULL');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE paiement 
            CHANGE name nom_produit VARCHAR(255) NOT NULL,
            CHANGE price prix_unitaire DOUBLE PRECISION NOT NULL,
            CHANGE quantity quantite INT NOT NULL,
            CHANGE total_price prix_total DOUBLE PRECISION NOT NULL,
            CHANGE payment_status statut_paiement VARCHAR(50) NOT NULL,
            CHANGE created_at date_paiement DATETIME NOT NULL');
    }
}
