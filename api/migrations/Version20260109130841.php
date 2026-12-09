<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260109130841 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE film (id INT AUTO_INCREMENT NOT NULL, duration_in_minutes INT NOT NULL, release_date DATETIME NOT NULL, director VARCHAR(128) NOT NULL, description LONGTEXT DEFAULT NULL, title_id INT NOT NULL, UNIQUE INDEX UNIQ_8244BE22A9F87BD (title_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE film ADD CONSTRAINT FK_8244BE22A9F87BD FOREIGN KEY (title_id) REFERENCES title (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE film DROP FOREIGN KEY FK_8244BE22A9F87BD');
        $this->addSql('DROP TABLE film');
    }
}
