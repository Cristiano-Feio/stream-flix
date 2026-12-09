<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251215173818 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE password_recovery (id INT AUTO_INCREMENT NOT NULL, recovery_token LONGTEXT NOT NULL, requested_at DATETIME NOT NULL, expired_at DATETIME NOT NULL, is_used TINYINT NOT NULL, user_account_id INT NOT NULL, UNIQUE INDEX UNIQ_63D401094B6D6541 (recovery_token), INDEX IDX_63D401093C0C9956 (user_account_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE subscription (id INT AUTO_INCREMENT NOT NULL, created_at DATETIME NOT NULL, started_at DATETIME NOT NULL, expires_at DATETIME NOT NULL, subscription_type_id INT NOT NULL, user_account_id INT NOT NULL, INDEX IDX_A3C664D3B6596C08 (subscription_type_id), INDEX IDX_A3C664D33C0C9956 (user_account_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE subscription_type (id INT AUTO_INCREMENT NOT NULL, fixed_price DOUBLE PRECISION NOT NULL, subscription_type VARCHAR(255) NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE password_recovery ADD CONSTRAINT FK_63D401093C0C9956 FOREIGN KEY (user_account_id) REFERENCES user_account (id)');
        $this->addSql('ALTER TABLE subscription ADD CONSTRAINT FK_A3C664D3B6596C08 FOREIGN KEY (subscription_type_id) REFERENCES subscription_type (id)');
        $this->addSql('ALTER TABLE subscription ADD CONSTRAINT FK_A3C664D33C0C9956 FOREIGN KEY (user_account_id) REFERENCES user_account (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE password_recovery DROP FOREIGN KEY FK_63D401093C0C9956');
        $this->addSql('ALTER TABLE subscription DROP FOREIGN KEY FK_A3C664D3B6596C08');
        $this->addSql('ALTER TABLE subscription DROP FOREIGN KEY FK_A3C664D33C0C9956');
        $this->addSql('DROP TABLE password_recovery');
        $this->addSql('DROP TABLE subscription');
        $this->addSql('DROP TABLE subscription_type');
    }
}
