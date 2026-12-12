<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261212002317 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE `admin` (id INT AUTO_INCREMENT NOT NULL, email VARCHAR(180) NOT NULL, roles JSON NOT NULL, password VARCHAR(255) NOT NULL, UNIQUE INDEX UNIQ_IDENTIFIER_EMAIL (email), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE cible (id INT AUTO_INCREMENT NOT NULL, numero INT NOT NULL, partie_id INT NOT NULL, grille_de_notation_id INT NOT NULL, INDEX IDX_E15DEC3BE075F7A4 (partie_id), INDEX IDX_E15DEC3B4A8A528D (grille_de_notation_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE grille_de_notation (id INT AUTO_INCREMENT NOT NULL, nom VARCHAR(100) NOT NULL, created_at DATETIME NOT NULL, partie_id INT NOT NULL, INDEX IDX_D4FE4972E075F7A4 (partie_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE participant (id INT AUTO_INCREMENT NOT NULL, prenom VARCHAR(100) NOT NULL, sex VARCHAR(20) NOT NULL, categorie VARCHAR(20) NOT NULL, cible_depart INT NOT NULL, statu VARCHAR(30) NOT NULL, created_at DATETIME NOT NULL, updated_at DATETIME DEFAULT NULL, partie_id INT NOT NULL, INDEX IDX_D79F6B11E075F7A4 (partie_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE partie (id INT AUTO_INCREMENT NOT NULL, nom VARCHAR(150) NOT NULL, description LONGTEXT DEFAULT NULL, nombre_de_cibles INT NOT NULL, fleches_par_cible INT NOT NULL, statu VARCHAR(30) NOT NULL, jeton_de_partage VARCHAR(100) NOT NULL, created_at DATETIME NOT NULL, updated_at DATETIME DEFAULT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE score (id INT AUTO_INCREMENT NOT NULL, numero_fleche INT NOT NULL, point INT NOT NULL, created_at DATETIME NOT NULL, updated_at DATETIME DEFAULT NULL, participant_id INT NOT NULL, cible_id INT NOT NULL, valeur_de_notation_id INT NOT NULL, UNIQUE INDEX UNIQ_SCORE_PARTICIPANT_CIBLE_FLECHE (participant_id, cible_id, numero_fleche), INDEX IDX_329937519D1C3019 (participant_id), INDEX IDX_32993751A96E5E09 (cible_id), INDEX IDX_329937517A6B6B0C (valeur_de_notation_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE valeur_de_notation (id INT AUTO_INCREMENT NOT NULL, label VARCHAR(50) NOT NULL, points INT NOT NULL, couleur VARCHAR(20) NOT NULL, ordre_affichage INT NOT NULL, created_at DATETIME NOT NULL, grille_de_notation_id INT NOT NULL, INDEX IDX_5C7FC8A54A8A528D (grille_de_notation_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE messenger_messages (id BIGINT AUTO_INCREMENT NOT NULL, body LONGTEXT NOT NULL, headers LONGTEXT NOT NULL, queue_name VARCHAR(190) NOT NULL, created_at DATETIME NOT NULL, available_at DATETIME NOT NULL, delivered_at DATETIME DEFAULT NULL, INDEX IDX_75EA56E0FB7336F0E3BD61CE16BA31DBBF396750 (queue_name, available_at, delivered_at, id), PRIMARY KEY (id))');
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
        $this->addSql('DROP TABLE `admin`');
        $this->addSql('DROP TABLE cible');
        $this->addSql('DROP TABLE grille_de_notation');
        $this->addSql('DROP TABLE participant');
        $this->addSql('DROP TABLE partie');
        $this->addSql('DROP TABLE score');
        $this->addSql('DROP TABLE valeur_de_notation');
        $this->addSql('DROP TABLE messenger_messages');
    }
}
