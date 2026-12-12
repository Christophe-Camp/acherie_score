<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261212002740 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE cible ADD CONSTRAINT FK_E15DEC3BE075F7A4 FOREIGN KEY (partie_id) REFERENCES partie (id)');
        $this->addSql('ALTER TABLE cible ADD CONSTRAINT FK_E15DEC3B4A8A528D FOREIGN KEY (grille_de_notation_id) REFERENCES grille_de_notation (id)');
        $this->addSql('ALTER TABLE grille_de_notation ADD CONSTRAINT FK_D4FE4972E075F7A4 FOREIGN KEY (partie_id) REFERENCES partie (id)');
        $this->addSql('ALTER TABLE participant ADD CONSTRAINT FK_D79F6B11E075F7A4 FOREIGN KEY (partie_id) REFERENCES partie (id)');
        $this->addSql('ALTER TABLE score ADD CONSTRAINT FK_329937519D1C3019 FOREIGN KEY (participant_id) REFERENCES participant (id)');
        $this->addSql('ALTER TABLE score ADD CONSTRAINT FK_32993751A96E5E09 FOREIGN KEY (cible_id) REFERENCES cible (id)');
        $this->addSql('ALTER TABLE score ADD CONSTRAINT FK_329937517A6B6B0C FOREIGN KEY (valeur_de_notation_id) REFERENCES valeur_de_notation (id)');
        $this->addSql('ALTER TABLE valeur_de_notation ADD CONSTRAINT FK_5C7FC8A54A8A528D FOREIGN KEY (grille_de_notation_id) REFERENCES grille_de_notation (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE cible DROP FOREIGN KEY FK_E15DEC3BE075F7A4');
        $this->addSql('ALTER TABLE cible DROP FOREIGN KEY FK_E15DEC3B4A8A528D');
        $this->addSql('ALTER TABLE grille_de_notation DROP FOREIGN KEY FK_D4FE4972E075F7A4');
        $this->addSql('ALTER TABLE participant DROP FOREIGN KEY FK_D79F6B11E075F7A4');
        $this->addSql('ALTER TABLE score DROP FOREIGN KEY FK_329937519D1C3019');
        $this->addSql('ALTER TABLE score DROP FOREIGN KEY FK_32993751A96E5E09');
        $this->addSql('ALTER TABLE score DROP FOREIGN KEY FK_329937517A6B6B0C');
        $this->addSql('ALTER TABLE valeur_de_notation DROP FOREIGN KEY FK_5C7FC8A54A8A528D');
    }
}
