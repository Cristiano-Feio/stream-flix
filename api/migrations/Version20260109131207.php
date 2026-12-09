<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260109131207 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE subtitles (id INT AUTO_INCREMENT NOT NULL, language_code VARCHAR(8) NOT NULL, subtitle_url LONGTEXT NOT NULL, is_caption TINYINT NOT NULL, episode_id INT NOT NULL, INDEX IDX_A739C986362B62A0 (episode_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE subtitles ADD CONSTRAINT FK_A739C986362B62A0 FOREIGN KEY (episode_id) REFERENCES episode (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE subtitles DROP FOREIGN KEY FK_A739C986362B62A0');
        $this->addSql('DROP TABLE subtitles');
    }
}
