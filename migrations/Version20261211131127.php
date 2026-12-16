<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261211131127 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE contrat (id INT AUTO_INCREMENT NOT NULL, status INT NOT NULL, deplacement TINYINT(1) NOT NULL, transport_fee_taken TINYINT(1) NOT NULL, lunck_taken TINYINT(1) NOT NULL, host_taken TINYINT(1) NOT NULL, bonus TINYINT(1) NOT NULL, work_hours JSON NOT NULL COMMENT \'(DC2Type:json)\', planned_activities VARCHAR(255) NOT NULL, sharing_token VARCHAR(255) NOT NULL, token_exp_date DATETIME NOT NULL, pdf_unsigned VARCHAR(255) NOT NULL, pdf_signed VARCHAR(255) NOT NULL, address_internship VARCHAR(255) NOT NULL, postal_code_internship VARCHAR(255) NOT NULL, city_internship VARCHAR(255) NOT NULL, country_internship VARCHAR(255) NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE internship_session (id INT AUTO_INCREMENT NOT NULL, school_year DATE NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE parameters (id INT AUTO_INCREMENT NOT NULL, provisor_name VARCHAR(255) NOT NULL, provisor_email VARCHAR(255) NOT NULL, ddfpt_name VARCHAR(255) NOT NULL, ddfpt_tel VARCHAR(255) NOT NULL, ddfpt_email VARCHAR(255) NOT NULL, email_format_student VARCHAR(255) NOT NULL, email_format_prof VARCHAR(255) NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP TABLE contrat');
        $this->addSql('DROP TABLE internship_session');
        $this->addSql('DROP TABLE parameters');
    }
}
