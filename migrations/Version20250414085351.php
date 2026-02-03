<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250414085351 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE categorie CHANGE nom nom VARCHAR(255) DEFAULT NULL');
        $this->addSql('ALTER TABLE contact CHANGE date date DATETIME DEFAULT NULL, CHANGE response response VARCHAR(255) DEFAULT NULL, CHANGE response_date response_date DATETIME DEFAULT NULL');
        $this->addSql('ALTER TABLE energie CHANGE timestamp timestamp DATETIME DEFAULT NULL, CHANGE energy_level energy_level DOUBLE PRECISION DEFAULT NULL, CHANGE energy_consumed energy_consumed DOUBLE PRECISION DEFAULT NULL, CHANGE energy_regenerated energy_regenerated DOUBLE PRECISION DEFAULT NULL, CHANGE charging_status charging_status VARCHAR(255) DEFAULT NULL, CHANGE remaining_range remaining_range DOUBLE PRECISION DEFAULT NULL');
        $this->addSql('ALTER TABLE gallery CHANGE title title VARCHAR(255) DEFAULT NULL, CHANGE image_path image_path VARCHAR(255) DEFAULT NULL');
        $this->addSql('ALTER TABLE modeles CHANGE nom nom VARCHAR(255) DEFAULT NULL, CHANGE description description VARCHAR(255) DEFAULT NULL, CHANGE image_path image_path VARCHAR(255) DEFAULT NULL, CHANGE prix prix VARCHAR(255) DEFAULT NULL');
        $this->addSql('ALTER TABLE product CHANGE name name VARCHAR(255) DEFAULT NULL, CHANGE description description VARCHAR(255) DEFAULT NULL, CHANGE image_path image_path VARCHAR(255) DEFAULT NULL, CHANGE category category VARCHAR(255) DEFAULT NULL, CHANGE price price NUMERIC(10, 2) DEFAULT NULL');
        $this->addSql('ALTER TABLE rendez_vous CHANGE updated_at updated_at DATETIME DEFAULT NULL');
        $this->addSql('ALTER TABLE repair ADD appointment_date DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', CHANGE description description VARCHAR(255) DEFAULT NULL');
        $this->addSql('ALTER TABLE repair RENAME INDEX fk_8ee434b1b83297e7 TO IDX_8EE43421B83297E7');
        $this->addSql('ALTER TABLE reservation CHANGE carte_grise_recto carte_grise_recto VARCHAR(255) DEFAULT NULL, CHANGE carte_grise_verso carte_grise_verso VARCHAR(255) DEFAULT NULL');
        $this->addSql('ALTER TABLE service CHANGE title title VARCHAR(255) DEFAULT NULL, CHANGE description description VARCHAR(255) DEFAULT NULL, CHANGE image_path image_path VARCHAR(255) DEFAULT NULL');
        $this->addSql('ALTER TABLE stock CHANGE piece_nom piece_nom VARCHAR(255) DEFAULT NULL, CHANGE prix_unitaire prix_unitaire DOUBLE PRECISION DEFAULT NULL, CHANGE fournisseur fournisseur VARCHAR(255) DEFAULT NULL');
        $this->addSql('ALTER TABLE user CHANGE roles roles JSON NOT NULL');
        $this->addSql('ALTER TABLE vehicule CHANGE modele modele VARCHAR(255) DEFAULT NULL, CHANGE immatriculation immatriculation VARCHAR(255) DEFAULT NULL, CHANGE statut statut VARCHAR(255) DEFAULT NULL, CHANGE carburant carburant VARCHAR(255) DEFAULT NULL, CHANGE pression_pneus pression_pneus DOUBLE PRECISION DEFAULT NULL, CHANGE temperateur_moteur temperateur_moteur DOUBLE PRECISION DEFAULT NULL, CHANGE loacalisation loacalisation VARCHAR(255) DEFAULT NULL, CHANGE batterie batterie DOUBLE PRECISION DEFAULT NULL, CHANGE marque marque VARCHAR(255) DEFAULT NULL');
        $this->addSql('ALTER TABLE vehicule RENAME INDEX fk_292fff1da76ed395 TO IDX_292FFF1DA76ED395');
        $this->addSql('ALTER TABLE vente CHANGE modele modele VARCHAR(255) DEFAULT NULL, CHANGE prix prix DOUBLE PRECISION DEFAULT NULL, CHANGE date date DATETIME DEFAULT NULL, CHANGE client_nom client_nom VARCHAR(255) DEFAULT NULL, CHANGE client_email client_email VARCHAR(255) DEFAULT NULL');
        $this->addSql('ALTER TABLE messenger_messages CHANGE delivered_at delivered_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\'');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE categorie CHANGE nom nom VARCHAR(255) DEFAULT \'NULL\'');
        $this->addSql('ALTER TABLE contact CHANGE date date DATETIME DEFAULT \'NULL\', CHANGE response response VARCHAR(255) DEFAULT \'NULL\', CHANGE response_date response_date DATETIME DEFAULT \'NULL\'');
        $this->addSql('ALTER TABLE energie CHANGE timestamp timestamp DATETIME DEFAULT \'NULL\', CHANGE energy_level energy_level DOUBLE PRECISION DEFAULT \'NULL\', CHANGE energy_consumed energy_consumed DOUBLE PRECISION DEFAULT \'NULL\', CHANGE energy_regenerated energy_regenerated DOUBLE PRECISION DEFAULT \'NULL\', CHANGE charging_status charging_status VARCHAR(255) DEFAULT \'NULL\', CHANGE remaining_range remaining_range DOUBLE PRECISION DEFAULT \'NULL\'');
        $this->addSql('ALTER TABLE gallery CHANGE title title VARCHAR(255) DEFAULT \'NULL\', CHANGE image_path image_path VARCHAR(255) DEFAULT \'NULL\'');
        $this->addSql('ALTER TABLE messenger_messages CHANGE delivered_at delivered_at DATETIME DEFAULT \'NULL\' COMMENT \'(DC2Type:datetime_immutable)\'');
        $this->addSql('ALTER TABLE modeles CHANGE nom nom VARCHAR(255) DEFAULT \'NULL\', CHANGE description description VARCHAR(255) DEFAULT \'NULL\', CHANGE image_path image_path VARCHAR(255) DEFAULT \'NULL\', CHANGE prix prix VARCHAR(255) DEFAULT \'NULL\'');
        $this->addSql('ALTER TABLE product CHANGE name name VARCHAR(255) DEFAULT \'NULL\', CHANGE description description VARCHAR(255) DEFAULT \'NULL\', CHANGE image_path image_path VARCHAR(255) DEFAULT \'NULL\', CHANGE category category VARCHAR(255) DEFAULT \'NULL\', CHANGE price price NUMERIC(10, 2) DEFAULT \'NULL\'');
        $this->addSql('ALTER TABLE rendez_vous CHANGE updated_at updated_at DATETIME DEFAULT \'NULL\'');
        $this->addSql('ALTER TABLE repair DROP appointment_date, CHANGE description description VARCHAR(255) DEFAULT \'NULL\'');
        $this->addSql('ALTER TABLE repair RENAME INDEX idx_8ee43421b83297e7 TO FK_8EE434B1B83297E7');
        $this->addSql('ALTER TABLE reservation CHANGE carte_grise_recto carte_grise_recto VARCHAR(255) DEFAULT \'NULL\', CHANGE carte_grise_verso carte_grise_verso VARCHAR(255) DEFAULT \'NULL\'');
        $this->addSql('ALTER TABLE service CHANGE title title VARCHAR(255) DEFAULT \'NULL\', CHANGE description description VARCHAR(255) DEFAULT \'NULL\', CHANGE image_path image_path VARCHAR(255) DEFAULT \'NULL\'');
        $this->addSql('ALTER TABLE stock CHANGE piece_nom piece_nom VARCHAR(255) DEFAULT \'NULL\', CHANGE prix_unitaire prix_unitaire DOUBLE PRECISION DEFAULT \'NULL\', CHANGE fournisseur fournisseur VARCHAR(255) DEFAULT \'NULL\'');
        $this->addSql('ALTER TABLE user CHANGE roles roles LONGTEXT CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_bin`');
        $this->addSql('ALTER TABLE vehicule CHANGE marque marque VARCHAR(255) DEFAULT \'NULL\', CHANGE modele modele VARCHAR(255) DEFAULT \'NULL\', CHANGE immatriculation immatriculation VARCHAR(255) DEFAULT \'NULL\', CHANGE statut statut VARCHAR(255) DEFAULT \'NULL\', CHANGE carburant carburant VARCHAR(255) DEFAULT \'NULL\', CHANGE pression_pneus pression_pneus DOUBLE PRECISION DEFAULT \'NULL\', CHANGE temperateur_moteur temperateur_moteur DOUBLE PRECISION DEFAULT \'NULL\', CHANGE loacalisation loacalisation VARCHAR(255) DEFAULT \'NULL\', CHANGE batterie batterie DOUBLE PRECISION DEFAULT \'NULL\'');
        $this->addSql('ALTER TABLE vehicule RENAME INDEX idx_292fff1da76ed395 TO FK_292FFF1DA76ED395');
        $this->addSql('ALTER TABLE vente CHANGE modele modele VARCHAR(255) DEFAULT \'NULL\', CHANGE prix prix DOUBLE PRECISION DEFAULT \'NULL\', CHANGE date date DATETIME DEFAULT \'NULL\', CHANGE client_nom client_nom VARCHAR(255) DEFAULT \'NULL\', CHANGE client_email client_email VARCHAR(255) DEFAULT \'NULL\'');
    }
}
