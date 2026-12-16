<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261211134759 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE contrat ADD organisations_id INT DEFAULT NULL, ADD tutors_id INT DEFAULT NULL, ADD etudiants_id INT DEFAULT NULL, ADD internship_sessions_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE contrat ADD CONSTRAINT FK_603499937A3DA19F FOREIGN KEY (organisations_id) REFERENCES organisation (id)');
        $this->addSql('ALTER TABLE contrat ADD CONSTRAINT FK_603499932DEBF0CB FOREIGN KEY (tutors_id) REFERENCES tutor (id)');
        $this->addSql('ALTER TABLE contrat ADD CONSTRAINT FK_60349993A873A5C6 FOREIGN KEY (etudiants_id) REFERENCES user (id)');
        $this->addSql('ALTER TABLE contrat ADD CONSTRAINT FK_60349993E9536A76 FOREIGN KEY (internship_sessions_id) REFERENCES internship_session (id)');
        $this->addSql('CREATE INDEX IDX_603499937A3DA19F ON contrat (organisations_id)');
        $this->addSql('CREATE INDEX IDX_603499932DEBF0CB ON contrat (tutors_id)');
        $this->addSql('CREATE INDEX IDX_60349993A873A5C6 ON contrat (etudiants_id)');
        $this->addSql('CREATE INDEX IDX_60349993E9536A76 ON contrat (internship_sessions_id)');
        $this->addSql('ALTER TABLE contrat_date ADD contrat_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE contrat_date ADD CONSTRAINT FK_E7CA92641823061F FOREIGN KEY (contrat_id) REFERENCES contrat (id)');
        $this->addSql('CREATE INDEX IDX_E7CA92641823061F ON contrat_date (contrat_id)');
        $this->addSql('ALTER TABLE internship_date ADD internship_session_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE internship_date ADD CONSTRAINT FK_E9B0A9ACF95F6108 FOREIGN KEY (internship_session_id) REFERENCES internship_session (id)');
        $this->addSql('CREATE INDEX IDX_E9B0A9ACF95F6108 ON internship_date (internship_session_id)');
        $this->addSql('ALTER TABLE internship_session ADD levels_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE internship_session ADD CONSTRAINT FK_6A54364EAF9C3A25 FOREIGN KEY (levels_id) REFERENCES level (id)');
        $this->addSql('CREATE INDEX IDX_6A54364EAF9C3A25 ON internship_session (levels_id)');
        $this->addSql('ALTER TABLE user ADD level_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE user ADD CONSTRAINT FK_8D93D6495FB14BA7 FOREIGN KEY (level_id) REFERENCES level (id)');
        $this->addSql('CREATE INDEX IDX_8D93D6495FB14BA7 ON user (level_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE contrat DROP FOREIGN KEY FK_603499937A3DA19F');
        $this->addSql('ALTER TABLE contrat DROP FOREIGN KEY FK_603499932DEBF0CB');
        $this->addSql('ALTER TABLE contrat DROP FOREIGN KEY FK_60349993A873A5C6');
        $this->addSql('ALTER TABLE contrat DROP FOREIGN KEY FK_60349993E9536A76');
        $this->addSql('DROP INDEX IDX_603499937A3DA19F ON contrat');
        $this->addSql('DROP INDEX IDX_603499932DEBF0CB ON contrat');
        $this->addSql('DROP INDEX IDX_60349993A873A5C6 ON contrat');
        $this->addSql('DROP INDEX IDX_60349993E9536A76 ON contrat');
        $this->addSql('ALTER TABLE contrat DROP organisations_id, DROP tutors_id, DROP etudiants_id, DROP internship_sessions_id');
        $this->addSql('ALTER TABLE contrat_date DROP FOREIGN KEY FK_E7CA92641823061F');
        $this->addSql('DROP INDEX IDX_E7CA92641823061F ON contrat_date');
        $this->addSql('ALTER TABLE contrat_date DROP contrat_id');
        $this->addSql('ALTER TABLE internship_session DROP FOREIGN KEY FK_6A54364EAF9C3A25');
        $this->addSql('DROP INDEX IDX_6A54364EAF9C3A25 ON internship_session');
        $this->addSql('ALTER TABLE internship_session DROP levels_id');
        $this->addSql('ALTER TABLE internship_date DROP FOREIGN KEY FK_E9B0A9ACF95F6108');
        $this->addSql('DROP INDEX IDX_E9B0A9ACF95F6108 ON internship_date');
        $this->addSql('ALTER TABLE internship_date DROP internship_session_id');
        $this->addSql('ALTER TABLE user DROP FOREIGN KEY FK_8D93D6495FB14BA7');
        $this->addSql('DROP INDEX IDX_8D93D6495FB14BA7 ON user');
        $this->addSql('ALTER TABLE user DROP level_id');
    }
}
