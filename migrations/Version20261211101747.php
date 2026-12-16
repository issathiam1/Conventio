<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261211101747 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE level ADD professor_level_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE level ADD CONSTRAINT FK_9AEACC1333E8F125 FOREIGN KEY (professor_level_id) REFERENCES professor_level (id)');
        $this->addSql('CREATE INDEX IDX_9AEACC1333E8F125 ON level (professor_level_id)');
        $this->addSql('ALTER TABLE user ADD professor_levels_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE user ADD CONSTRAINT FK_8D93D649AC468193 FOREIGN KEY (professor_levels_id) REFERENCES professor_level (id)');
        $this->addSql('CREATE INDEX IDX_8D93D649AC468193 ON user (professor_levels_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE level DROP FOREIGN KEY FK_9AEACC1333E8F125');
        $this->addSql('DROP INDEX IDX_9AEACC1333E8F125 ON level');
        $this->addSql('ALTER TABLE level DROP professor_level_id');
        $this->addSql('ALTER TABLE user DROP FOREIGN KEY FK_8D93D649AC468193');
        $this->addSql('DROP INDEX IDX_8D93D649AC468193 ON user');
        $this->addSql('ALTER TABLE user DROP professor_levels_id');
    }
}
