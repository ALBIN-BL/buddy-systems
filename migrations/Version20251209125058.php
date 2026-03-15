<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251209125058 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE adress (id INT AUTO_INCREMENT NOT NULL, city VARCHAR(50) NOT NULL, cp VARCHAR(6) NOT NULL, line1 VARCHAR(100) NOT NULL, line2 VARCHAR(100) DEFAULT NULL, line3 VARCHAR(100) DEFAULT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE chat (id INT AUTO_INCREMENT NOT NULL, sender_id INT NOT NULL, datecreation DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', message LONGTEXT DEFAULT NULL, INDEX IDX_659DF2AAF624B39D (sender_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE receive (chat_id INT NOT NULL, group_id INT NOT NULL, INDEX IDX_6F7331311A9A7125 (chat_id), INDEX IDX_6F733131FE54D947 (group_id), PRIMARY KEY(chat_id, group_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE evenement (id INT AUTO_INCREMENT NOT NULL, location_id INT NOT NULL, organizer_id INT NOT NULL, date DATE NOT NULL, max_number_registration INT NOT NULL, description LONGTEXT DEFAULT NULL, INDEX IDX_B26681E64D218E (location_id), INDEX IDX_B26681E876C4DDA (organizer_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE participate (evenement_id INT NOT NULL, user_id INT NOT NULL, INDEX IDX_D02B138FD02F13 (evenement_id), INDEX IDX_D02B138A76ED395 (user_id), PRIMARY KEY(evenement_id, user_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE `group` (id INT AUTO_INCREMENT NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE interest (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(50) NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE log (id INT AUTO_INCREMENT NOT NULL, log LONGTEXT NOT NULL, date DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE media (id INT AUTO_INCREMENT NOT NULL, chat_id INT DEFAULT NULL, media LONGBLOB NOT NULL, INDEX IDX_6A2CA10C1A9A7125 (chat_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE reporting (id INT AUTO_INCREMENT NOT NULL, chat_id INT NOT NULL, author_id INT NOT NULL, moderator_id INT DEFAULT NULL, reason VARCHAR(100) DEFAULT NULL, INDEX IDX_BD7CFA9F1A9A7125 (chat_id), INDEX IDX_BD7CFA9FF675F31B (author_id), INDEX IDX_BD7CFA9FD0AFA354 (moderator_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE stay (id INT AUTO_INCREMENT NOT NULL, location_id INT NOT NULL, datestart DATE DEFAULT NULL, date_end DATE DEFAULT NULL, INDEX IDX_5E09839C64D218E (location_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE stay_user (stay_id INT NOT NULL, user_id INT NOT NULL, INDEX IDX_10453EC3FB3AF7D6 (stay_id), INDEX IDX_10453EC3A76ED395 (user_id), PRIMARY KEY(stay_id, user_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE type_user (id INT AUTO_INCREMENT NOT NULL, lib_type VARCHAR(25) NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE `user` (id INT AUTO_INCREMENT NOT NULL, type_user_id INT NOT NULL, sponsor_id INT DEFAULT NULL, lastname VARCHAR(50) NOT NULL, firstname VARCHAR(50) NOT NULL, datebirth DATETIME NOT NULL, study VARCHAR(50) NOT NULL, nationality VARCHAR(50) NOT NULL, phone VARCHAR(20) DEFAULT NULL, profile_picture LONGBLOB DEFAULT NULL, gender VARCHAR(20) DEFAULT NULL, email VARCHAR(100) NOT NULL, sha512pass VARCHAR(128) NOT NULL, INDEX IDX_8D93D6498F4FBC60 (type_user_id), INDEX IDX_8D93D64912F7FB51 (sponsor_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE possessing (user_id INT NOT NULL, adress_id INT NOT NULL, INDEX IDX_9929B6A7A76ED395 (user_id), INDEX IDX_9929B6A78486F9AC (adress_id), PRIMARY KEY(user_id, adress_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE have (user_id INT NOT NULL, interest_id INT NOT NULL, INDEX IDX_D27EEA40A76ED395 (user_id), INDEX IDX_D27EEA405A95FF89 (interest_id), PRIMARY KEY(user_id, interest_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE belong (user_id INT NOT NULL, group_id INT NOT NULL, INDEX IDX_BFFF81BBA76ED395 (user_id), INDEX IDX_BFFF81BBFE54D947 (group_id), PRIMARY KEY(user_id, group_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE user_log (user_id INT NOT NULL, log_id INT NOT NULL, INDEX IDX_6429094EA76ED395 (user_id), INDEX IDX_6429094EEA675D86 (log_id), PRIMARY KEY(user_id, log_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE messenger_messages (id BIGINT AUTO_INCREMENT NOT NULL, body LONGTEXT NOT NULL, headers LONGTEXT NOT NULL, queue_name VARCHAR(190) NOT NULL, created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', available_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', delivered_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', INDEX IDX_75EA56E0FB7336F0 (queue_name), INDEX IDX_75EA56E0E3BD61CE (available_at), INDEX IDX_75EA56E016BA31DB (delivered_at), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE chat ADD CONSTRAINT FK_659DF2AAF624B39D FOREIGN KEY (sender_id) REFERENCES `user` (id)');
        $this->addSql('ALTER TABLE receive ADD CONSTRAINT FK_6F7331311A9A7125 FOREIGN KEY (chat_id) REFERENCES chat (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE receive ADD CONSTRAINT FK_6F733131FE54D947 FOREIGN KEY (group_id) REFERENCES `group` (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE evenement ADD CONSTRAINT FK_B26681E64D218E FOREIGN KEY (location_id) REFERENCES adress (id)');
        $this->addSql('ALTER TABLE evenement ADD CONSTRAINT FK_B26681E876C4DDA FOREIGN KEY (organizer_id) REFERENCES `user` (id)');
        $this->addSql('ALTER TABLE participate ADD CONSTRAINT FK_D02B138FD02F13 FOREIGN KEY (evenement_id) REFERENCES evenement (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE participate ADD CONSTRAINT FK_D02B138A76ED395 FOREIGN KEY (user_id) REFERENCES `user` (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE media ADD CONSTRAINT FK_6A2CA10C1A9A7125 FOREIGN KEY (chat_id) REFERENCES chat (id)');
        $this->addSql('ALTER TABLE reporting ADD CONSTRAINT FK_BD7CFA9F1A9A7125 FOREIGN KEY (chat_id) REFERENCES chat (id)');
        $this->addSql('ALTER TABLE reporting ADD CONSTRAINT FK_BD7CFA9FF675F31B FOREIGN KEY (author_id) REFERENCES `user` (id)');
        $this->addSql('ALTER TABLE reporting ADD CONSTRAINT FK_BD7CFA9FD0AFA354 FOREIGN KEY (moderator_id) REFERENCES `user` (id)');
        $this->addSql('ALTER TABLE stay ADD CONSTRAINT FK_5E09839C64D218E FOREIGN KEY (location_id) REFERENCES adress (id)');
        $this->addSql('ALTER TABLE stay_user ADD CONSTRAINT FK_10453EC3FB3AF7D6 FOREIGN KEY (stay_id) REFERENCES stay (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE stay_user ADD CONSTRAINT FK_10453EC3A76ED395 FOREIGN KEY (user_id) REFERENCES `user` (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE `user` ADD CONSTRAINT FK_8D93D6498F4FBC60 FOREIGN KEY (type_user_id) REFERENCES type_user (id)');
        $this->addSql('ALTER TABLE `user` ADD CONSTRAINT FK_8D93D64912F7FB51 FOREIGN KEY (sponsor_id) REFERENCES `user` (id)');
        $this->addSql('ALTER TABLE possessing ADD CONSTRAINT FK_9929B6A7A76ED395 FOREIGN KEY (user_id) REFERENCES `user` (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE possessing ADD CONSTRAINT FK_9929B6A78486F9AC FOREIGN KEY (adress_id) REFERENCES adress (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE have ADD CONSTRAINT FK_D27EEA40A76ED395 FOREIGN KEY (user_id) REFERENCES `user` (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE have ADD CONSTRAINT FK_D27EEA405A95FF89 FOREIGN KEY (interest_id) REFERENCES interest (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE belong ADD CONSTRAINT FK_BFFF81BBA76ED395 FOREIGN KEY (user_id) REFERENCES `user` (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE belong ADD CONSTRAINT FK_BFFF81BBFE54D947 FOREIGN KEY (group_id) REFERENCES `group` (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE user_log ADD CONSTRAINT FK_6429094EA76ED395 FOREIGN KEY (user_id) REFERENCES `user` (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE user_log ADD CONSTRAINT FK_6429094EEA675D86 FOREIGN KEY (log_id) REFERENCES log (id) ON DELETE CASCADE');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE chat DROP FOREIGN KEY FK_659DF2AAF624B39D');
        $this->addSql('ALTER TABLE receive DROP FOREIGN KEY FK_6F7331311A9A7125');
        $this->addSql('ALTER TABLE receive DROP FOREIGN KEY FK_6F733131FE54D947');
        $this->addSql('ALTER TABLE evenement DROP FOREIGN KEY FK_B26681E64D218E');
        $this->addSql('ALTER TABLE evenement DROP FOREIGN KEY FK_B26681E876C4DDA');
        $this->addSql('ALTER TABLE participate DROP FOREIGN KEY FK_D02B138FD02F13');
        $this->addSql('ALTER TABLE participate DROP FOREIGN KEY FK_D02B138A76ED395');
        $this->addSql('ALTER TABLE media DROP FOREIGN KEY FK_6A2CA10C1A9A7125');
        $this->addSql('ALTER TABLE reporting DROP FOREIGN KEY FK_BD7CFA9F1A9A7125');
        $this->addSql('ALTER TABLE reporting DROP FOREIGN KEY FK_BD7CFA9FF675F31B');
        $this->addSql('ALTER TABLE reporting DROP FOREIGN KEY FK_BD7CFA9FD0AFA354');
        $this->addSql('ALTER TABLE stay DROP FOREIGN KEY FK_5E09839C64D218E');
        $this->addSql('ALTER TABLE stay_user DROP FOREIGN KEY FK_10453EC3FB3AF7D6');
        $this->addSql('ALTER TABLE stay_user DROP FOREIGN KEY FK_10453EC3A76ED395');
        $this->addSql('ALTER TABLE `user` DROP FOREIGN KEY FK_8D93D6498F4FBC60');
        $this->addSql('ALTER TABLE `user` DROP FOREIGN KEY FK_8D93D64912F7FB51');
        $this->addSql('ALTER TABLE possessing DROP FOREIGN KEY FK_9929B6A7A76ED395');
        $this->addSql('ALTER TABLE possessing DROP FOREIGN KEY FK_9929B6A78486F9AC');
        $this->addSql('ALTER TABLE have DROP FOREIGN KEY FK_D27EEA40A76ED395');
        $this->addSql('ALTER TABLE have DROP FOREIGN KEY FK_D27EEA405A95FF89');
        $this->addSql('ALTER TABLE belong DROP FOREIGN KEY FK_BFFF81BBA76ED395');
        $this->addSql('ALTER TABLE belong DROP FOREIGN KEY FK_BFFF81BBFE54D947');
        $this->addSql('ALTER TABLE user_log DROP FOREIGN KEY FK_6429094EA76ED395');
        $this->addSql('ALTER TABLE user_log DROP FOREIGN KEY FK_6429094EEA675D86');
        $this->addSql('DROP TABLE adress');
        $this->addSql('DROP TABLE chat');
        $this->addSql('DROP TABLE receive');
        $this->addSql('DROP TABLE evenement');
        $this->addSql('DROP TABLE participate');
        $this->addSql('DROP TABLE `group`');
        $this->addSql('DROP TABLE interest');
        $this->addSql('DROP TABLE log');
        $this->addSql('DROP TABLE media');
        $this->addSql('DROP TABLE reporting');
        $this->addSql('DROP TABLE stay');
        $this->addSql('DROP TABLE stay_user');
        $this->addSql('DROP TABLE type_user');
        $this->addSql('DROP TABLE `user`');
        $this->addSql('DROP TABLE possessing');
        $this->addSql('DROP TABLE have');
        $this->addSql('DROP TABLE belong');
        $this->addSql('DROP TABLE user_log');
        $this->addSql('DROP TABLE messenger_messages');
    }
}
