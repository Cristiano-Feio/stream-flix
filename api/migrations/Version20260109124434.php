<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260109124434 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE token (id INT AUTO_INCREMENT NOT NULL, token_value VARCHAR(150) NOT NULL, token_type VARCHAR(20) NOT NULL, issued_at DATETIME NOT NULL, expires_at DATETIME NOT NULL, is_used TINYINT NOT NULL, user_account_id INT NOT NULL, INDEX IDX_5F37A13B3C0C9956 (user_account_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE token ADD CONSTRAINT FK_5F37A13B3C0C9956 FOREIGN KEY (user_account_id) REFERENCES user_account (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE token DROP FOREIGN KEY FK_5F37A13B3C0C9956');
        $this->addSql('DROP TABLE token');
    }
}
