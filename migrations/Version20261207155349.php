<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261207155349 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE serie_acteur (idSerie INT NOT NULL, idActeur INT NOT NULL, INDEX IDX_1D50880BBDFED029 (idSerie), INDEX IDX_1D50880B89EB7BF8 (idActeur), PRIMARY KEY (idSerie, idActeur)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE serie_acteur ADD CONSTRAINT FK_1D50880BBDFED029 FOREIGN KEY (idSerie) REFERENCES serie (id)');
        $this->addSql('ALTER TABLE serie_acteur ADD CONSTRAINT FK_1D50880B89EB7BF8 FOREIGN KEY (idActeur) REFERENCES personne (id)');
        $this->addSql('ALTER TABLE serie ADD idRealisateur INT DEFAULT NULL');
        $this->addSql('ALTER TABLE serie ADD CONSTRAINT FK_AA3A93347CEC186 FOREIGN KEY (idRealisateur) REFERENCES personne (id)');
        $this->addSql('CREATE INDEX IDX_AA3A93347CEC186 ON serie (idRealisateur)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE serie_acteur DROP FOREIGN KEY FK_1D50880BBDFED029');
        $this->addSql('ALTER TABLE serie_acteur DROP FOREIGN KEY FK_1D50880B89EB7BF8');
        $this->addSql('DROP TABLE serie_acteur');
        $this->addSql('ALTER TABLE serie DROP FOREIGN KEY FK_AA3A93347CEC186');
        $this->addSql('DROP INDEX IDX_AA3A93347CEC186 ON serie');
        $this->addSql('ALTER TABLE serie DROP idRealisateur');
    }
}
