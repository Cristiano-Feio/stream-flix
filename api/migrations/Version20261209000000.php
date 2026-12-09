<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261209000000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Create all StreamFlix tables';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE age_category (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(128) NOT NULL, min_age INT NOT NULL, max_age INT NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE episode (id INT AUTO_INCREMENT NOT NULL, season_id INT NOT NULL, title_id INT NOT NULL, episode_duration INT NOT NULL, episode_description LONGTEXT NOT NULL, episode_name VARCHAR(150) NOT NULL, episode_number INT NOT NULL, INDEX IDX_DDAA1CDA4EC001D1 (season_id), INDEX IDX_DDAA1CDAA9F87BD (title_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE film (id INT AUTO_INCREMENT NOT NULL, duration_in_minutes INT NOT NULL, release_date DATETIME NOT NULL, director VARCHAR(128) NOT NULL, description LONGTEXT DEFAULT NULL, title_id INT NOT NULL, UNIQUE INDEX UNIQ_8244BE22A9F87BD (title_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE genre (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(128) NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE invitation (id INT AUTO_INCREMENT NOT NULL, inviter_email VARCHAR(150) NOT NULL, invitee_email VARCHAR(150) NOT NULL, status VARCHAR(50) NOT NULL, discount_valid_until DATETIME NOT NULL, invitor_id INT NOT NULL, invitee_id INT DEFAULT NULL, INDEX IDX_F11D61A2FD2F57A5 (invitor_id), INDEX IDX_F11D61A27A512022 (invitee_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE password_recovery (id INT AUTO_INCREMENT NOT NULL, recovery_token LONGTEXT NOT NULL, requested_at DATETIME NOT NULL, expired_at DATETIME NOT NULL, is_used TINYINT NOT NULL, user_account_id INT NOT NULL, UNIQUE INDEX UNIQ_63D401094B6D6541 (recovery_token), INDEX IDX_63D401093C0C9956 (user_account_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE profile (id INT AUTO_INCREMENT NOT NULL, profile_name VARCHAR(128) NOT NULL, password_hash LONGTEXT DEFAULT NULL, image_url VARCHAR(255) DEFAULT NULL, age_category VARCHAR(50) DEFAULT NULL, account_id INT NOT NULL, INDEX IDX_8157AA0F9B6B5FBA (account_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE season (id INT AUTO_INCREMENT NOT NULL, series_id INT NOT NULL, INDEX IDX_F0E45BA95278319C (series_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE series (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(150) NOT NULL, title_id INT NOT NULL, INDEX IDX_3A10012DA9F87BD (title_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE subscription (id INT AUTO_INCREMENT NOT NULL, created_at DATETIME NOT NULL, started_at DATETIME NOT NULL, expires_at DATETIME NOT NULL, subscription_type_id INT NOT NULL, user_account_id INT NOT NULL, INDEX IDX_A3C664D3B6596C08 (subscription_type_id), INDEX IDX_A3C664D33C0C9956 (user_account_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE subscription_type (id INT AUTO_INCREMENT NOT NULL, fixed_price DOUBLE PRECISION NOT NULL, subscription_type VARCHAR(255) NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE subtitles (id INT AUTO_INCREMENT NOT NULL, language_code VARCHAR(8) NOT NULL, subtitle_url LONGTEXT NOT NULL, is_caption TINYINT NOT NULL, episode_id INT NOT NULL, INDEX IDX_A739C986362B62A0 (episode_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE title (id INT AUTO_INCREMENT NOT NULL, title_name VARCHAR(200) NOT NULL, title_type VARCHAR(255) NOT NULL, description LONGTEXT NOT NULL, available_quality JSON NOT NULL, min_age INT NOT NULL, tmdb_id INT DEFAULT NULL, genre_id INT DEFAULT NULL, INDEX IDX_2B36786B4296D31F (genre_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE title_genre (id INT AUTO_INCREMENT NOT NULL, title_id INT NOT NULL, genre_id INT NOT NULL, INDEX IDX_43A1858FA9F87BD (title_id), INDEX IDX_43A1858F4296D31F (genre_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE token (id INT AUTO_INCREMENT NOT NULL, token_value VARCHAR(150) NOT NULL, token_type VARCHAR(255) NOT NULL, issued_at DATETIME NOT NULL, expires_at DATETIME NOT NULL, is_used TINYINT NOT NULL, user_account_id INT DEFAULT NULL, INDEX IDX_5F37A13B3C0C9956 (user_account_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE user_account (id INT AUTO_INCREMENT NOT NULL, email VARCHAR(150) NOT NULL, password_hash VARCHAR(255) NOT NULL, roles JSON NOT NULL, is_verified TINYINT NOT NULL, is_blocked TINYINT NOT NULL, created_at DATETIME NOT NULL, UNIQUE INDEX UNIQ_253B48AEE7927C74 (email), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE watch_history (id INT AUTO_INCREMENT NOT NULL, watched_at DATETIME NOT NULL, last_known_position INT NOT NULL, is_finished TINYINT NOT NULL, has_user_stopped TINYINT NOT NULL, profile_id INT NOT NULL, title_id INT NOT NULL, INDEX IDX_DE44EFD8CCFA12B8 (profile_id), INDEX IDX_DE44EFD8A9F87BD (title_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE watchlist (id INT AUTO_INCREMENT NOT NULL, added_at DATETIME NOT NULL, profile_id INT NOT NULL, title_id INT NOT NULL, INDEX IDX_340388D3CCFA12B8 (profile_id), INDEX IDX_340388D3A9F87BD (title_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE episode ADD CONSTRAINT FK_DDAA1CDA4EC001D1 FOREIGN KEY (season_id) REFERENCES season (id)');
        $this->addSql('ALTER TABLE episode ADD CONSTRAINT FK_DDAA1CDAA9F87BD FOREIGN KEY (title_id) REFERENCES title (id)');
        $this->addSql('ALTER TABLE film ADD CONSTRAINT FK_8244BE22A9F87BD FOREIGN KEY (title_id) REFERENCES title (id)');
        $this->addSql('ALTER TABLE invitation ADD CONSTRAINT FK_F11D61A2FD2F57A5 FOREIGN KEY (invitor_id) REFERENCES user_account (id)');
        $this->addSql('ALTER TABLE invitation ADD CONSTRAINT FK_F11D61A27A512022 FOREIGN KEY (invitee_id) REFERENCES user_account (id)');
        $this->addSql('ALTER TABLE password_recovery ADD CONSTRAINT FK_63D401093C0C9956 FOREIGN KEY (user_account_id) REFERENCES user_account (id)');
        $this->addSql('ALTER TABLE profile ADD CONSTRAINT FK_8157AA0F9B6B5FBA FOREIGN KEY (account_id) REFERENCES user_account (id)');
        $this->addSql('ALTER TABLE season ADD CONSTRAINT FK_F0E45BA95278319C FOREIGN KEY (series_id) REFERENCES series (id)');
        $this->addSql('ALTER TABLE series ADD CONSTRAINT FK_3A10012DA9F87BD FOREIGN KEY (title_id) REFERENCES title (id)');
        $this->addSql('ALTER TABLE subscription ADD CONSTRAINT FK_A3C664D3B6596C08 FOREIGN KEY (subscription_type_id) REFERENCES subscription_type (id)');
        $this->addSql('ALTER TABLE subscription ADD CONSTRAINT FK_A3C664D33C0C9956 FOREIGN KEY (user_account_id) REFERENCES user_account (id)');
        $this->addSql('ALTER TABLE subtitles ADD CONSTRAINT FK_A739C986362B62A0 FOREIGN KEY (episode_id) REFERENCES episode (id)');
        $this->addSql('ALTER TABLE title ADD CONSTRAINT FK_2B36786B4296D31F FOREIGN KEY (genre_id) REFERENCES genre (id)');
        $this->addSql('ALTER TABLE title_genre ADD CONSTRAINT FK_43A1858FA9F87BD FOREIGN KEY (title_id) REFERENCES title (id)');
        $this->addSql('ALTER TABLE title_genre ADD CONSTRAINT FK_43A1858F4296D31F FOREIGN KEY (genre_id) REFERENCES genre (id)');
        $this->addSql('ALTER TABLE token ADD CONSTRAINT FK_5F37A13B3C0C9956 FOREIGN KEY (user_account_id) REFERENCES user_account (id)');
        $this->addSql('ALTER TABLE watch_history ADD CONSTRAINT FK_DE44EFD8CCFA12B8 FOREIGN KEY (profile_id) REFERENCES profile (id)');
        $this->addSql('ALTER TABLE watch_history ADD CONSTRAINT FK_DE44EFD8A9F87BD FOREIGN KEY (title_id) REFERENCES title (id)');
        $this->addSql('ALTER TABLE watchlist ADD CONSTRAINT FK_340388D3CCFA12B8 FOREIGN KEY (profile_id) REFERENCES profile (id)');
        $this->addSql('ALTER TABLE watchlist ADD CONSTRAINT FK_340388D3A9F87BD FOREIGN KEY (title_id) REFERENCES title (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE episode DROP FOREIGN KEY FK_DDAA1CDA4EC001D1');
        $this->addSql('ALTER TABLE episode DROP FOREIGN KEY FK_DDAA1CDAA9F87BD');
        $this->addSql('ALTER TABLE film DROP FOREIGN KEY FK_8244BE22A9F87BD');
        $this->addSql('ALTER TABLE invitation DROP FOREIGN KEY FK_F11D61A2FD2F57A5');
        $this->addSql('ALTER TABLE invitation DROP FOREIGN KEY FK_F11D61A27A512022');
        $this->addSql('ALTER TABLE password_recovery DROP FOREIGN KEY FK_63D401093C0C9956');
        $this->addSql('ALTER TABLE profile DROP FOREIGN KEY FK_8157AA0F9B6B5FBA');
        $this->addSql('ALTER TABLE season DROP FOREIGN KEY FK_F0E45BA95278319C');
        $this->addSql('ALTER TABLE series DROP FOREIGN KEY FK_3A10012DA9F87BD');
        $this->addSql('ALTER TABLE subscription DROP FOREIGN KEY FK_A3C664D3B6596C08');
        $this->addSql('ALTER TABLE subscription DROP FOREIGN KEY FK_A3C664D33C0C9956');
        $this->addSql('ALTER TABLE subtitles DROP FOREIGN KEY FK_A739C986362B62A0');
        $this->addSql('ALTER TABLE title DROP FOREIGN KEY FK_2B36786B4296D31F');
        $this->addSql('ALTER TABLE title_genre DROP FOREIGN KEY FK_43A1858FA9F87BD');
        $this->addSql('ALTER TABLE title_genre DROP FOREIGN KEY FK_43A1858F4296D31F');
        $this->addSql('ALTER TABLE token DROP FOREIGN KEY FK_5F37A13B3C0C9956');
        $this->addSql('ALTER TABLE watch_history DROP FOREIGN KEY FK_DE44EFD8CCFA12B8');
        $this->addSql('ALTER TABLE watch_history DROP FOREIGN KEY FK_DE44EFD8A9F87BD');
        $this->addSql('ALTER TABLE watchlist DROP FOREIGN KEY FK_340388D3CCFA12B8');
        $this->addSql('ALTER TABLE watchlist DROP FOREIGN KEY FK_340388D3A9F87BD');
        $this->addSql('DROP TABLE age_category');
        $this->addSql('DROP TABLE episode');
        $this->addSql('DROP TABLE film');
        $this->addSql('DROP TABLE genre');
        $this->addSql('DROP TABLE invitation');
        $this->addSql('DROP TABLE password_recovery');
        $this->addSql('DROP TABLE profile');
        $this->addSql('DROP TABLE season');
        $this->addSql('DROP TABLE series');
        $this->addSql('DROP TABLE subscription');
        $this->addSql('DROP TABLE subscription_type');
        $this->addSql('DROP TABLE subtitles');
        $this->addSql('DROP TABLE title');
        $this->addSql('DROP TABLE title_genre');
        $this->addSql('DROP TABLE token');
        $this->addSql('DROP TABLE user_account');
        $this->addSql('DROP TABLE watch_history');
        $this->addSql('DROP TABLE watchlist');
    }
}
