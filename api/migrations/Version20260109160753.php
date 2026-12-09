<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260109160753 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE title_genre (id INT AUTO_INCREMENT NOT NULL, title_id INT NOT NULL, genre_id INT NOT NULL, INDEX IDX_43A1858FA9F87BD (title_id), INDEX IDX_43A1858F4296D31F (genre_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE title_genre ADD CONSTRAINT FK_43A1858FA9F87BD FOREIGN KEY (title_id) REFERENCES title (id)');
        $this->addSql('ALTER TABLE title_genre ADD CONSTRAINT FK_43A1858F4296D31F FOREIGN KEY (genre_id) REFERENCES genre (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE title_genre DROP FOREIGN KEY FK_43A1858FA9F87BD');
        $this->addSql('ALTER TABLE title_genre DROP FOREIGN KEY FK_43A1858F4296D31F');
        $this->addSql('DROP TABLE title_genre');
    }
}
