<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261210185544 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE news_articles (id INT AUTO_INCREMENT NOT NULL, title VARCHAR(200) NOT NULL, summary VARCHAR(500) NOT NULL, content LONGTEXT NOT NULL, image_path VARCHAR(255) DEFAULT NULL, status VARCHAR(20) NOT NULL, published_at DATETIME DEFAULT NULL, created_at DATETIME NOT NULL, updated_at DATETIME NOT NULL, author_id INT NOT NULL, category_id INT NOT NULL, INDEX IDX_F6E39239F675F31B (author_id), INDEX IDX_F6E3923912469DE2 (category_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE news_articles ADD CONSTRAINT FK_F6E39239F675F31B FOREIGN KEY (author_id) REFERENCES users (id) ON DELETE RESTRICT');
        $this->addSql('ALTER TABLE news_articles ADD CONSTRAINT FK_F6E3923912469DE2 FOREIGN KEY (category_id) REFERENCES categories (id) ON DELETE RESTRICT');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE news_articles DROP FOREIGN KEY FK_F6E39239F675F31B');
        $this->addSql('ALTER TABLE news_articles DROP FOREIGN KEY FK_F6E3923912469DE2');
        $this->addSql('DROP TABLE news_articles');
    }
}
