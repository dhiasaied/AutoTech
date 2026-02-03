<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250410223353 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE categorie CHANGE nom nom VARCHAR(255) DEFAULT NULL');
        $this->addSql('ALTER TABLE energie CHANGE timestamp timestamp DATETIME DEFAULT NULL, CHANGE energy_level energy_level DOUBLE PRECISION DEFAULT NULL, CHANGE energy_consumed energy_consumed DOUBLE PRECISION DEFAULT NULL, CHANGE energy_regenerated energy_regenerated DOUBLE PRECISION DEFAULT NULL, CHANGE charging_status charging_status VARCHAR(255) DEFAULT NULL, CHANGE remaining_range remaining_range DOUBLE PRECISION DEFAULT NULL');
        $this->addSql('ALTER TABLE evenement CHANGE location location VARCHAR(50) DEFAULT NULL, CHANGE status status VARCHAR(20) DEFAULT NULL, CHANGE updated_at updated_at DATETIME DEFAULT NULL');
        $this->addSql('ALTER TABLE gallery CHANGE title title VARCHAR(255) DEFAULT NULL, CHANGE image_path image_path VARCHAR(255) DEFAULT NULL');
        $this->addSql('ALTER TABLE modeles CHANGE nom nom VARCHAR(255) DEFAULT NULL, CHANGE description description VARCHAR(255) DEFAULT NULL, CHANGE image_path image_path VARCHAR(255) DEFAULT NULL, CHANGE prix prix VARCHAR(255) DEFAULT NULL');
        $this->addSql('ALTER TABLE product CHANGE name name VARCHAR(255) DEFAULT NULL, CHANGE description description VARCHAR(255) DEFAULT NULL, CHANGE image_path image_path VARCHAR(255) DEFAULT NULL, CHANGE category category VARCHAR(255) DEFAULT NULL, CHANGE price price NUMERIC(10, 2) DEFAULT NULL');
        $this->addSql('ALTER TABLE reservation ADD user_id INT NOT NULL, CHANGE date_mise_en_circulation date_mise_en_circulation DATETIME NOT NULL, CHANGE immatriculation immatriculation VARCHAR(20) NOT NULL, CHANGE marque marque VARCHAR(50) NOT NULL, CHANGE modele modele VARCHAR(50) NOT NULL, CHANGE numero_serie numero_serie VARCHAR(20) NOT NULL, CHANGE type_vehicule type_vehicule VARCHAR(50) NOT NULL, CHANGE nom_prenom_proprietaire nom_prenom_proprietaire VARCHAR(100) NOT NULL, CHANGE date_emission date_emission DATETIME NOT NULL, CHANGE duree_validite duree_validite INT NOT NULL, CHANGE carte_grise_recto carte_grise_recto VARCHAR(255) DEFAULT NULL, CHANGE carte_grise_verso carte_grise_verso VARCHAR(255) DEFAULT NULL');
        $this->addSql('ALTER TABLE reservation ADD CONSTRAINT FK_42C84955A76ED395 FOREIGN KEY (user_id) REFERENCES user (id)');
        $this->addSql('CREATE INDEX IDX_42C84955A76ED395 ON reservation (user_id)');
        $this->addSql('ALTER TABLE service CHANGE description description VARCHAR(255) DEFAULT NULL, CHANGE title title VARCHAR(255) DEFAULT NULL, CHANGE image_path image_path VARCHAR(255) DEFAULT NULL');
        $this->addSql('ALTER TABLE stock CHANGE piece_nom piece_nom VARCHAR(255) DEFAULT NULL, CHANGE prix_unitaire prix_unitaire DOUBLE PRECISION DEFAULT NULL, CHANGE fournisseur fournisseur VARCHAR(255) DEFAULT NULL');
        $this->addSql('ALTER TABLE vehicule CHANGE modele modele VARCHAR(255) DEFAULT NULL, CHANGE immatriculation immatriculation VARCHAR(255) DEFAULT NULL, CHANGE statut statut VARCHAR(255) DEFAULT NULL, CHANGE carburant carburant VARCHAR(255) DEFAULT NULL, CHANGE pression_pneus pression_pneus DOUBLE PRECISION DEFAULT NULL, CHANGE temperateur_moteur temperateur_moteur DOUBLE PRECISION DEFAULT NULL, CHANGE loacalisation loacalisation VARCHAR(255) DEFAULT NULL, CHANGE batterie batterie DOUBLE PRECISION DEFAULT NULL');
        $this->addSql('ALTER TABLE vente CHANGE modele modele VARCHAR(255) DEFAULT NULL, CHANGE prix prix DOUBLE PRECISION DEFAULT NULL, CHANGE date date DATETIME DEFAULT NULL, CHANGE client_nom client_nom VARCHAR(255) DEFAULT NULL, CHANGE client_email client_email VARCHAR(255) DEFAULT NULL');
        $this->addSql('ALTER TABLE messenger_messages CHANGE delivered_at delivered_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\'');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE categorie CHANGE nom nom VARCHAR(255) DEFAULT \'NULL\'');
        $this->addSql('ALTER TABLE energie CHANGE timestamp timestamp DATETIME DEFAULT \'NULL\', CHANGE energy_level energy_level DOUBLE PRECISION DEFAULT \'NULL\', CHANGE energy_consumed energy_consumed DOUBLE PRECISION DEFAULT \'NULL\', CHANGE energy_regenerated energy_regenerated DOUBLE PRECISION DEFAULT \'NULL\', CHANGE charging_status charging_status VARCHAR(255) DEFAULT \'NULL\', CHANGE remaining_range remaining_range DOUBLE PRECISION DEFAULT \'NULL\'');
        $this->addSql('ALTER TABLE evenement CHANGE location location VARCHAR(50) DEFAULT \'NULL\', CHANGE status status VARCHAR(20) DEFAULT \'NULL\', CHANGE updated_at updated_at DATETIME DEFAULT \'NULL\'');
        $this->addSql('ALTER TABLE gallery CHANGE title title VARCHAR(255) DEFAULT \'NULL\', CHANGE image_path image_path VARCHAR(255) DEFAULT \'NULL\'');
        $this->addSql('ALTER TABLE messenger_messages CHANGE delivered_at delivered_at DATETIME DEFAULT \'NULL\' COMMENT \'(DC2Type:datetime_immutable)\'');
        $this->addSql('ALTER TABLE modeles CHANGE nom nom VARCHAR(255) DEFAULT \'NULL\', CHANGE description description VARCHAR(255) DEFAULT \'NULL\', CHANGE image_path image_path VARCHAR(255) DEFAULT \'NULL\', CHANGE prix prix VARCHAR(255) DEFAULT \'NULL\'');
        $this->addSql('ALTER TABLE product CHANGE name name VARCHAR(255) DEFAULT \'NULL\', CHANGE description description VARCHAR(255) DEFAULT \'NULL\', CHANGE image_path image_path VARCHAR(255) DEFAULT \'NULL\', CHANGE category category VARCHAR(255) DEFAULT \'NULL\', CHANGE price price NUMERIC(10, 2) DEFAULT \'NULL\'');
        $this->addSql('ALTER TABLE reservation DROP FOREIGN KEY FK_42C84955A76ED395');
        $this->addSql('DROP INDEX IDX_42C84955A76ED395 ON reservation');
        $this->addSql('ALTER TABLE reservation DROP user_id, CHANGE immatriculation immatriculation VARCHAR(255) NOT NULL, CHANGE marque marque VARCHAR(255) NOT NULL, CHANGE modele modele VARCHAR(255) NOT NULL, CHANGE numero_serie numero_serie VARCHAR(255) NOT NULL, CHANGE type_vehicule type_vehicule VARCHAR(255) NOT NULL, CHANGE date_mise_en_circulation date_mise_en_circulation DATE NOT NULL, CHANGE nom_prenom_proprietaire nom_prenom_proprietaire VARCHAR(255) NOT NULL, CHANGE date_emission date_emission DATE DEFAULT \'NULL\', CHANGE duree_validite duree_validite INT DEFAULT NULL, CHANGE carte_grise_recto carte_grise_recto VARCHAR(255) DEFAULT \'NULL\', CHANGE carte_grise_verso carte_grise_verso VARCHAR(255) DEFAULT \'NULL\'');
        $this->addSql('ALTER TABLE service CHANGE title title VARCHAR(255) DEFAULT \'NULL\', CHANGE description description VARCHAR(255) DEFAULT \'NULL\', CHANGE image_path image_path VARCHAR(255) DEFAULT \'NULL\'');
        $this->addSql('ALTER TABLE stock CHANGE piece_nom piece_nom VARCHAR(255) DEFAULT \'NULL\', CHANGE prix_unitaire prix_unitaire DOUBLE PRECISION DEFAULT \'NULL\', CHANGE fournisseur fournisseur VARCHAR(255) DEFAULT \'NULL\'');
        $this->addSql('ALTER TABLE vehicule CHANGE modele modele VARCHAR(255) DEFAULT \'NULL\', CHANGE immatriculation immatriculation VARCHAR(255) DEFAULT \'NULL\', CHANGE statut statut VARCHAR(255) DEFAULT \'NULL\', CHANGE carburant carburant VARCHAR(255) DEFAULT \'NULL\', CHANGE pression_pneus pression_pneus DOUBLE PRECISION DEFAULT \'NULL\', CHANGE temperateur_moteur temperateur_moteur DOUBLE PRECISION DEFAULT \'NULL\', CHANGE loacalisation loacalisation VARCHAR(255) DEFAULT \'NULL\', CHANGE batterie batterie DOUBLE PRECISION DEFAULT \'NULL\'');
        $this->addSql('ALTER TABLE vente CHANGE modele modele VARCHAR(255) DEFAULT \'NULL\', CHANGE prix prix DOUBLE PRECISION DEFAULT \'NULL\', CHANGE date date DATETIME DEFAULT \'NULL\', CHANGE client_nom client_nom VARCHAR(255) DEFAULT \'NULL\', CHANGE client_email client_email VARCHAR(255) DEFAULT \'NULL\'');
    }
}
