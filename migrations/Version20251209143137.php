<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251209143137 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE participate DROP FOREIGN KEY FK_D02B138FD02F13');
        $this->addSql('CREATE TABLE event (id INT AUTO_INCREMENT NOT NULL, location_id INT NOT NULL, organizer_id INT NOT NULL, date DATE NOT NULL, max_number_registration INT NOT NULL, description LONGTEXT DEFAULT NULL, INDEX IDX_3BAE0AA764D218E (location_id), INDEX IDX_3BAE0AA7876C4DDA (organizer_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE event ADD CONSTRAINT FK_3BAE0AA764D218E FOREIGN KEY (location_id) REFERENCES adress (id)');
        $this->addSql('ALTER TABLE event ADD CONSTRAINT FK_3BAE0AA7876C4DDA FOREIGN KEY (organizer_id) REFERENCES `user` (id)');
        $this->addSql('ALTER TABLE evenement DROP FOREIGN KEY FK_B26681E64D218E');
        $this->addSql('ALTER TABLE evenement DROP FOREIGN KEY FK_B26681E876C4DDA');
        $this->addSql('DROP TABLE evenement');
        $this->addSql('DROP INDEX IDX_D02B138FD02F13 ON participate');
        $this->addSql('DROP INDEX `primary` ON participate');
        $this->addSql('ALTER TABLE participate CHANGE evenement_id event_id INT NOT NULL');
        $this->addSql('ALTER TABLE participate ADD CONSTRAINT FK_D02B13871F7E88B FOREIGN KEY (event_id) REFERENCES event (id) ON DELETE CASCADE');
        $this->addSql('CREATE INDEX IDX_D02B13871F7E88B ON participate (event_id)');
        $this->addSql('ALTER TABLE participate ADD PRIMARY KEY (event_id, user_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE participate DROP FOREIGN KEY FK_D02B13871F7E88B');
        $this->addSql('CREATE TABLE evenement (id INT AUTO_INCREMENT NOT NULL, location_id INT NOT NULL, organizer_id INT NOT NULL, date DATE NOT NULL, max_number_registration INT NOT NULL, description LONGTEXT CHARACTER SET utf8mb4 DEFAULT NULL COLLATE `utf8mb4_unicode_ci`, INDEX IDX_B26681E876C4DDA (organizer_id), INDEX IDX_B26681E64D218E (location_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB COMMENT = \'\' ');
        $this->addSql('ALTER TABLE evenement ADD CONSTRAINT FK_B26681E64D218E FOREIGN KEY (location_id) REFERENCES adress (id)');
        $this->addSql('ALTER TABLE evenement ADD CONSTRAINT FK_B26681E876C4DDA FOREIGN KEY (organizer_id) REFERENCES user (id)');
        $this->addSql('ALTER TABLE event DROP FOREIGN KEY FK_3BAE0AA764D218E');
        $this->addSql('ALTER TABLE event DROP FOREIGN KEY FK_3BAE0AA7876C4DDA');
        $this->addSql('DROP TABLE event');
        $this->addSql('DROP INDEX IDX_D02B13871F7E88B ON participate');
        $this->addSql('DROP INDEX `PRIMARY` ON participate');
        $this->addSql('ALTER TABLE participate CHANGE event_id evenement_id INT NOT NULL');
        $this->addSql('ALTER TABLE participate ADD CONSTRAINT FK_D02B138FD02F13 FOREIGN KEY (evenement_id) REFERENCES evenement (id) ON DELETE CASCADE');
        $this->addSql('CREATE INDEX IDX_D02B138FD02F13 ON participate (evenement_id)');
        $this->addSql('ALTER TABLE participate ADD PRIMARY KEY (evenement_id, user_id)');
    }
}
