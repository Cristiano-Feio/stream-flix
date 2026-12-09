<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260115203856 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE profile ADD image_url VARCHAR(255) DEFAULT NULL, ADD age_category VARCHAR(50) DEFAULT NULL, CHANGE password_hash password_hash LONGTEXT DEFAULT NULL');
        $this->addSql('ALTER TABLE title ADD tmdb_id INT DEFAULT NULL, CHANGE genre_id genre_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE token CHANGE token_type token_type VARCHAR(255) NOT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE profile DROP image_url, DROP age_category, CHANGE password_hash password_hash LONGTEXT NOT NULL');
        $this->addSql('ALTER TABLE title DROP tmdb_id, CHANGE genre_id genre_id INT NOT NULL');
        $this->addSql('ALTER TABLE token CHANGE token_type token_type VARCHAR(20) NOT NULL');
    }
}
