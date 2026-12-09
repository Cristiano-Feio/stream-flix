<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260109113754 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE invitation (id INT AUTO_INCREMENT NOT NULL, status VARCHAR(50) NOT NULL, discount_valid_until DATETIME NOT NULL, invitor_id INT NOT NULL, invitee_id INT NOT NULL, INDEX IDX_F11D61A2FD2F57A5 (invitor_id), INDEX IDX_F11D61A27A512022 (invitee_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE invitation ADD CONSTRAINT FK_F11D61A2FD2F57A5 FOREIGN KEY (invitor_id) REFERENCES user_account (id)');
        $this->addSql('ALTER TABLE invitation ADD CONSTRAINT FK_F11D61A27A512022 FOREIGN KEY (invitee_id) REFERENCES user_account (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE invitation DROP FOREIGN KEY FK_F11D61A2FD2F57A5');
        $this->addSql('ALTER TABLE invitation DROP FOREIGN KEY FK_F11D61A27A512022');
        $this->addSql('DROP TABLE invitation');
    }
}
