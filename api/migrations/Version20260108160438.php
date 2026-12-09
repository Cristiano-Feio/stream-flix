<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260108160438 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE age_category (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(128) NOT NULL, min_age INT NOT NULL, max_age INT NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE episode (id INT AUTO_INCREMENT NOT NULL, season_id INT NOT NULL, title_id INT NOT NULL, episode_duration INT NOT NULL, episode_description LONGTEXT NOT NULL, episode_name VARCHAR(150) NOT NULL, episode_number INT NOT NULL, INDEX IDX_DDAA1CDA4EC001D1 (season_id), INDEX IDX_DDAA1CDAA9F87BD (title_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE password_recovery (id INT AUTO_INCREMENT NOT NULL, recovery_token LONGTEXT NOT NULL, requested_at DATETIME NOT NULL, expired_at DATETIME NOT NULL, is_used TINYINT NOT NULL, user_account_id INT NOT NULL, UNIQUE INDEX UNIQ_63D401094B6D6541 (recovery_token), INDEX IDX_63D401093C0C9956 (user_account_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE profile (id INT AUTO_INCREMENT NOT NULL, profile_name VARCHAR(128) NOT NULL, password_hash LONGTEXT NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE season (id INT AUTO_INCREMENT NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE subscription (id INT AUTO_INCREMENT NOT NULL, created_at DATETIME NOT NULL, started_at DATETIME NOT NULL, expires_at DATETIME NOT NULL, subscription_type_id INT NOT NULL, user_account_id INT NOT NULL, INDEX IDX_A3C664D3B6596C08 (subscription_type_id), INDEX IDX_A3C664D33C0C9956 (user_account_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE subscription_type (id INT AUTO_INCREMENT NOT NULL, fixed_price DOUBLE PRECISION NOT NULL, subscription_type VARCHAR(255) NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE title (id INT AUTO_INCREMENT NOT NULL, title_name VARCHAR(200) NOT NULL, title_type VARCHAR(255) NOT NULL, description LONGTEXT NOT NULL, available_quality JSON NOT NULL, min_age INT NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE user_account (id INT AUTO_INCREMENT NOT NULL, email VARCHAR(150) NOT NULL, password_hash VARCHAR(255) NOT NULL, is_verified TINYINT NOT NULL, is_blocked TINYINT NOT NULL, UNIQUE INDEX UNIQ_253B48AEE7927C74 (email), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE watchlist (id INT AUTO_INCREMENT NOT NULL, added_at DATETIME NOT NULL, profile_id INT NOT NULL, title_id INT NOT NULL, INDEX IDX_340388D3CCFA12B8 (profile_id), INDEX IDX_340388D3A9F87BD (title_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE episode ADD CONSTRAINT FK_DDAA1CDA4EC001D1 FOREIGN KEY (season_id) REFERENCES season (id)');
        $this->addSql('ALTER TABLE episode ADD CONSTRAINT FK_DDAA1CDAA9F87BD FOREIGN KEY (title_id) REFERENCES title (id)');
        $this->addSql('ALTER TABLE password_recovery ADD CONSTRAINT FK_63D401093C0C9956 FOREIGN KEY (user_account_id) REFERENCES user_account (id)');
        $this->addSql('ALTER TABLE subscription ADD CONSTRAINT FK_A3C664D3B6596C08 FOREIGN KEY (subscription_type_id) REFERENCES subscription_type (id)');
        $this->addSql('ALTER TABLE subscription ADD CONSTRAINT FK_A3C664D33C0C9956 FOREIGN KEY (user_account_id) REFERENCES user_account (id)');
        $this->addSql('ALTER TABLE watchlist ADD CONSTRAINT FK_340388D3CCFA12B8 FOREIGN KEY (profile_id) REFERENCES profile (id)');
        $this->addSql('ALTER TABLE watchlist ADD CONSTRAINT FK_340388D3A9F87BD FOREIGN KEY (title_id) REFERENCES title (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE episode DROP FOREIGN KEY FK_DDAA1CDA4EC001D1');
        $this->addSql('ALTER TABLE episode DROP FOREIGN KEY FK_DDAA1CDAA9F87BD');
        $this->addSql('ALTER TABLE password_recovery DROP FOREIGN KEY FK_63D401093C0C9956');
        $this->addSql('ALTER TABLE subscription DROP FOREIGN KEY FK_A3C664D3B6596C08');
        $this->addSql('ALTER TABLE subscription DROP FOREIGN KEY FK_A3C664D33C0C9956');
        $this->addSql('ALTER TABLE watchlist DROP FOREIGN KEY FK_340388D3CCFA12B8');
        $this->addSql('ALTER TABLE watchlist DROP FOREIGN KEY FK_340388D3A9F87BD');
        $this->addSql('DROP TABLE age_category');
        $this->addSql('DROP TABLE episode');
        $this->addSql('DROP TABLE password_recovery');
        $this->addSql('DROP TABLE profile');
        $this->addSql('DROP TABLE season');
        $this->addSql('DROP TABLE subscription');
        $this->addSql('DROP TABLE subscription_type');
        $this->addSql('DROP TABLE title');
        $this->addSql('DROP TABLE user_account');
        $this->addSql('DROP TABLE watchlist');
    }
}
