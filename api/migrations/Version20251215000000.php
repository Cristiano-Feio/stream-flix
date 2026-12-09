<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20251215000000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add roles/created_at to user_account and owner relation to profile';
    }

    public function up(Schema $schema): void
    {
        // user_account enhancements
        $this->addSql("ALTER TABLE user_account ADD roles JSON NOT NULL DEFAULT (JSON_ARRAY('ROLE_USER')) AFTER password_hash, ADD created_at DATETIME NOT NULL AFTER is_blocked");

        // profile ownership
        $this->addSql('ALTER TABLE profile ADD owner_id INT NOT NULL AFTER password_hash');
        $this->addSql('ALTER TABLE profile ADD CONSTRAINT FK_D6B8621B7E3C61F9 FOREIGN KEY (owner_id) REFERENCES user_account (id) ON DELETE CASCADE');
        $this->addSql('CREATE INDEX IDX_D6B8621B7E3C61F9 ON profile (owner_id)');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE profile DROP FOREIGN KEY FK_D6B8621B7E3C61F9');
        $this->addSql('DROP INDEX IDX_D6B8621B7E3C61F9 ON profile');
        $this->addSql('ALTER TABLE profile DROP owner_id');
        $this->addSql('ALTER TABLE user_account DROP roles, DROP created_at');
    }
}

