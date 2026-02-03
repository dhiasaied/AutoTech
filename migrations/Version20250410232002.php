<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250410232002 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE rendezvous (id INT AUTO_INCREMENT NOT NULL, start DATETIME NOT NULL, end DATETIME NOT NULL, title VARCHAR(255) NOT NULL, description VARCHAR(255) NOT NULL, all_day TINYINT(1) NOT NULL, background_color VARCHAR(7) NOT NULL, border_color VARCHAR(7) NOT NULL, text_color VARCHAR(7) NOT NULL, created_at DATETIME NOT NULL, updated_at DATETIME DEFAULT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8 COLLATE `utf8_unicode_ci` ENGINE = InnoDB');
        $this->addSql('DROP TABLE rendez_vous');
        $this->addSql('ALTER TABLE categorie CHANGE nom nom VARCHAR(255) DEFAULT NULL');
        $this->addSql('ALTER TABLE energie CHANGE timestamp timestamp DATETIME DEFAULT NULL, CHANGE energy_level energy_level DOUBLE PRECISION DEFAULT NULL, CHANGE energy_consumed energy_consumed DOUBLE PRECISION DEFAULT NULL, CHANGE energy_regenerated energy_regenerated DOUBLE PRECISION DEFAULT NULL, CHANGE charging_status charging_status VARCHAR(255) DEFAULT NULL, CHANGE remaining_range remaining_range DOUBLE PRECISION DEFAULT NULL');
        $this->addSql('ALTER TABLE gallery CHANGE title title VARCHAR(255) DEFAULT NULL, CHANGE image_path image_path VARCHAR(255) DEFAULT NULL');
        $this->addSql('ALTER TABLE modeles CHANGE nom nom VARCHAR(255) DEFAULT NULL, CHANGE description description VARCHAR(255) DEFAULT NULL, CHANGE image_path image_path VARCHAR(255) DEFAULT NULL, CHANGE prix prix VARCHAR(255) DEFAULT NULL');
        $this->addSql('ALTER TABLE product CHANGE name name VARCHAR(255) DEFAULT NULL, CHANGE description description VARCHAR(255) DEFAULT NULL, CHANGE image_path image_path VARCHAR(255) DEFAULT NULL, CHANGE category category VARCHAR(255) DEFAULT NULL, CHANGE price price NUMERIC(10, 2) DEFAULT NULL');
        $this->addSql('ALTER TABLE reservation CHANGE carte_grise_recto carte_grise_recto VARCHAR(255) DEFAULT NULL, CHANGE carte_grise_verso carte_grise_verso VARCHAR(255) DEFAULT NULL');
        $this->addSql('ALTER TABLE service CHANGE title title VARCHAR(255) DEFAULT NULL, CHANGE description description VARCHAR(255) DEFAULT NULL, CHANGE image_path image_path VARCHAR(255) DEFAULT NULL');
        $this->addSql('ALTER TABLE stock CHANGE piece_nom piece_nom VARCHAR(255) DEFAULT NULL, CHANGE prix_unitaire prix_unitaire DOUBLE PRECISION DEFAULT NULL, CHANGE fournisseur fournisseur VARCHAR(255) DEFAULT NULL');
        $this->addSql('ALTER TABLE vehicule CHANGE modele modele VARCHAR(255) DEFAULT NULL, CHANGE immatriculation immatriculation VARCHAR(255) DEFAULT NULL, CHANGE statut statut VARCHAR(255) DEFAULT NULL, CHANGE carburant carburant VARCHAR(255) DEFAULT NULL, CHANGE pression_pneus pression_pneus DOUBLE PRECISION DEFAULT NULL, CHANGE temperateur_moteur temperateur_moteur DOUBLE PRECISION DEFAULT NULL, CHANGE loacalisation loacalisation VARCHAR(255) DEFAULT NULL, CHANGE batterie batterie DOUBLE PRECISION DEFAULT NULL');
        $this->addSql('ALTER TABLE vente CHANGE modele modele VARCHAR(255) DEFAULT NULL, CHANGE prix prix DOUBLE PRECISION DEFAULT NULL, CHANGE date date DATETIME DEFAULT NULL, CHANGE client_nom client_nom VARCHAR(255) DEFAULT NULL, CHANGE client_email client_email VARCHAR(255) DEFAULT NULL');
        $this->addSql('ALTER TABLE messenger_messages CHANGE delivered_at delivered_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\'');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE rendez_vous (id INT AUTO_INCREMENT NOT NULL, title VARCHAR(255) CHARACTER SET utf8 NOT NULL COLLATE `utf8_unicode_ci`, start_date DATE NOT NULL, end_date DATE NOT NULL, description LONGTEXT CHARACTER SET utf8 NOT NULL COLLATE `utf8_unicode_ci`, location VARCHAR(50) CHARACTER SET utf8 DEFAULT \'NULL\' COLLATE `utf8_unicode_ci`, status VARCHAR(20) CHARACTER SET utf8 DEFAULT \'NULL\' COLLATE `utf8_unicode_ci`, created_at DATETIME NOT NULL, updated_at DATETIME DEFAULT \'NULL\', PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8 COLLATE `utf8_unicode_ci` ENGINE = InnoDB COMMENT = \'\' ');
        $this->addSql('DROP TABLE rendezvous');
        $this->addSql('ALTER TABLE categorie CHANGE nom nom VARCHAR(255) DEFAULT \'NULL\'');
        $this->addSql('ALTER TABLE energie CHANGE timestamp timestamp DATETIME DEFAULT \'NULL\', CHANGE energy_level energy_level DOUBLE PRECISION DEFAULT \'NULL\', CHANGE energy_consumed energy_consumed DOUBLE PRECISION DEFAULT \'NULL\', CHANGE energy_regenerated energy_regenerated DOUBLE PRECISION DEFAULT \'NULL\', CHANGE charging_status charging_status VARCHAR(255) DEFAULT \'NULL\', CHANGE remaining_range remaining_range DOUBLE PRECISION DEFAULT \'NULL\'');
        $this->addSql('ALTER TABLE gallery CHANGE title title VARCHAR(255) DEFAULT \'NULL\', CHANGE image_path image_path VARCHAR(255) DEFAULT \'NULL\'');
        $this->addSql('ALTER TABLE messenger_messages CHANGE delivered_at delivered_at DATETIME DEFAULT \'NULL\' COMMENT \'(DC2Type:datetime_immutable)\'');
        $this->addSql('ALTER TABLE modeles CHANGE nom nom VARCHAR(255) DEFAULT \'NULL\', CHANGE description description VARCHAR(255) DEFAULT \'NULL\', CHANGE image_path image_path VARCHAR(255) DEFAULT \'NULL\', CHANGE prix prix VARCHAR(255) DEFAULT \'NULL\'');
        $this->addSql('ALTER TABLE product CHANGE name name VARCHAR(255) DEFAULT \'NULL\', CHANGE description description VARCHAR(255) DEFAULT \'NULL\', CHANGE image_path image_path VARCHAR(255) DEFAULT \'NULL\', CHANGE category category VARCHAR(255) DEFAULT \'NULL\', CHANGE price price NUMERIC(10, 2) DEFAULT \'NULL\'');
        $this->addSql('ALTER TABLE reservation CHANGE carte_grise_recto carte_grise_recto VARCHAR(255) DEFAULT \'NULL\', CHANGE carte_grise_verso carte_grise_verso VARCHAR(255) DEFAULT \'NULL\'');
        $this->addSql('ALTER TABLE service CHANGE title title VARCHAR(255) DEFAULT \'NULL\', CHANGE description description VARCHAR(255) DEFAULT \'NULL\', CHANGE image_path image_path VARCHAR(255) DEFAULT \'NULL\'');
        $this->addSql('ALTER TABLE stock CHANGE piece_nom piece_nom VARCHAR(255) DEFAULT \'NULL\', CHANGE prix_unitaire prix_unitaire DOUBLE PRECISION DEFAULT \'NULL\', CHANGE fournisseur fournisseur VARCHAR(255) DEFAULT \'NULL\'');
        $this->addSql('ALTER TABLE vehicule CHANGE modele modele VARCHAR(255) DEFAULT \'NULL\', CHANGE immatriculation immatriculation VARCHAR(255) DEFAULT \'NULL\', CHANGE statut statut VARCHAR(255) DEFAULT \'NULL\', CHANGE carburant carburant VARCHAR(255) DEFAULT \'NULL\', CHANGE pression_pneus pression_pneus DOUBLE PRECISION DEFAULT \'NULL\', CHANGE temperateur_moteur temperateur_moteur DOUBLE PRECISION DEFAULT \'NULL\', CHANGE loacalisation loacalisation VARCHAR(255) DEFAULT \'NULL\', CHANGE batterie batterie DOUBLE PRECISION DEFAULT \'NULL\'');
        $this->addSql('ALTER TABLE vente CHANGE modele modele VARCHAR(255) DEFAULT \'NULL\', CHANGE prix prix DOUBLE PRECISION DEFAULT \'NULL\', CHANGE date date DATETIME DEFAULT \'NULL\', CHANGE client_nom client_nom VARCHAR(255) DEFAULT \'NULL\', CHANGE client_email client_email VARCHAR(255) DEFAULT \'NULL\'');
    }
}
