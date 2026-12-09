<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260116032345 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE invitation ADD inviter_email VARCHAR(150) NOT NULL, ADD invitee_email VARCHAR(150) NOT NULL, CHANGE invitee_id invitee_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE title CHANGE genre_id genre_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE token CHANGE token_type token_type VARCHAR(255) NOT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE invitation DROP inviter_email, DROP invitee_email, CHANGE invitee_id invitee_id INT NOT NULL');
        $this->addSql('ALTER TABLE title CHANGE genre_id genre_id INT NOT NULL');
        $this->addSql('ALTER TABLE token CHANGE token_type token_type VARCHAR(20) NOT NULL');
    }
}
