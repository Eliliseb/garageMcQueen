<?php

declare(strict_types=1);

namespace App\Migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261214080016 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE carburant (id INT AUTO_INCREMENT NOT NULL, nom VARCHAR(255) NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE img (id INT AUTO_INCREMENT NOT NULL, fichier VARCHAR(255) NOT NULL, id_voiture_id INT NOT NULL, INDEX IDX_BBC2C8ACA40B286D (id_voiture_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE marques (id INT AUTO_INCREMENT NOT NULL, nom VARCHAR(255) NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE voiture (id INT AUTO_INCREMENT NOT NULL, model VARCHAR(255) NOT NULL, slug VARCHAR(255) NOT NULL, km DOUBLE PRECISION NOT NULL, prix NUMERIC(10, 2) NOT NULL, nbr_proprietaire DOUBLE PRECISION NOT NULL, cylindre DOUBLE PRECISION NOT NULL, puissance DOUBLE PRECISION NOT NULL, annee_circu DATE NOT NULL, transmission VARCHAR(255) NOT NULL, description LONGTEXT NOT NULL, option_txt LONGTEXT DEFAULT NULL, cover VARCHAR(255) NOT NULL, marque_id INT NOT NULL, carburant_id INT NOT NULL, INDEX IDX_E9E2810F4827B9B2 (marque_id), INDEX IDX_E9E2810F32DAAD24 (carburant_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE messenger_messages (id BIGINT AUTO_INCREMENT NOT NULL, body LONGTEXT NOT NULL, headers LONGTEXT NOT NULL, queue_name VARCHAR(190) NOT NULL, created_at DATETIME NOT NULL, available_at DATETIME NOT NULL, delivered_at DATETIME DEFAULT NULL, INDEX IDX_75EA56E0FB7336F0E3BD61CE16BA31DBBF396750 (queue_name, available_at, delivered_at, id), PRIMARY KEY (id))');
        $this->addSql('ALTER TABLE img ADD CONSTRAINT FK_BBC2C8ACA40B286D FOREIGN KEY (id_voiture_id) REFERENCES voiture (id)');
        $this->addSql('ALTER TABLE voiture ADD CONSTRAINT FK_E9E2810F4827B9B2 FOREIGN KEY (marque_id) REFERENCES marques (id)');
        $this->addSql('ALTER TABLE voiture ADD CONSTRAINT FK_E9E2810F32DAAD24 FOREIGN KEY (carburant_id) REFERENCES carburant (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE img DROP FOREIGN KEY FK_BBC2C8ACA40B286D');
        $this->addSql('ALTER TABLE voiture DROP FOREIGN KEY FK_E9E2810F4827B9B2');
        $this->addSql('ALTER TABLE voiture DROP FOREIGN KEY FK_E9E2810F32DAAD24');
        $this->addSql('DROP TABLE carburant');
        $this->addSql('DROP TABLE img');
        $this->addSql('DROP TABLE marques');
        $this->addSql('DROP TABLE voiture');
        $this->addSql('DROP TABLE messenger_messages');
    }
}
