<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260109131747 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE watch_history (id INT AUTO_INCREMENT NOT NULL, watched_at DATETIME NOT NULL, last_known_position INT NOT NULL, is_finished TINYINT NOT NULL, has_user_stopped TINYINT NOT NULL, profile_id INT NOT NULL, title_id INT NOT NULL, INDEX IDX_DE44EFD8CCFA12B8 (profile_id), INDEX IDX_DE44EFD8A9F87BD (title_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE watch_history ADD CONSTRAINT FK_DE44EFD8CCFA12B8 FOREIGN KEY (profile_id) REFERENCES profile (id)');
        $this->addSql('ALTER TABLE watch_history ADD CONSTRAINT FK_DE44EFD8A9F87BD FOREIGN KEY (title_id) REFERENCES title (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE watch_history DROP FOREIGN KEY FK_DE44EFD8CCFA12B8');
        $this->addSql('ALTER TABLE watch_history DROP FOREIGN KEY FK_DE44EFD8A9F87BD');
        $this->addSql('DROP TABLE watch_history');
    }
}
