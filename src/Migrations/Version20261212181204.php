<?php

declare(strict_types=1);

namespace App\Migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261212181204 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE img DROP FOREIGN KEY `FK_BBC2C8ACA40B286D`');
        $this->addSql('DROP INDEX IDX_BBC2C8ACA40B286D ON img');
        $this->addSql('ALTER TABLE img CHANGE voiture_id id_voiture_id INT NOT NULL');
        $this->addSql('ALTER TABLE img ADD CONSTRAINT FK_BBC2C8ACA40B286D FOREIGN KEY (id_voiture_id) REFERENCES voiture (id)');
        $this->addSql('CREATE INDEX IDX_BBC2C8ACA40B286D ON img (id_voiture_id)');
        $this->addSql('ALTER TABLE voiture ADD cover VARCHAR(255) NOT NULL, CHANGE transmission transmission VARCHAR(255) NOT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE img DROP FOREIGN KEY FK_BBC2C8ACA40B286D');
        $this->addSql('DROP INDEX IDX_BBC2C8ACA40B286D ON img');
        $this->addSql('ALTER TABLE img CHANGE id_voiture_id voiture_id INT NOT NULL');
        $this->addSql('ALTER TABLE img ADD CONSTRAINT `FK_BBC2C8ACA40B286D` FOREIGN KEY (voiture_id) REFERENCES voiture (id) ON UPDATE NO ACTION ON DELETE NO ACTION');
        $this->addSql('CREATE INDEX IDX_BBC2C8ACA40B286D ON img (voiture_id)');
        $this->addSql('ALTER TABLE voiture DROP cover, CHANGE transmission transmission VARCHAR(255) DEFAULT NULL');
    }
}
