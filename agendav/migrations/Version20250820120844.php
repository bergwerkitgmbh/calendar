<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250820120844 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE preference (id SERIAL NOT NULL, username VARCHAR(255) NOT NULL, options TEXT NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE TABLE principal (id SERIAL NOT NULL, url VARCHAR(255) NOT NULL, displayname VARCHAR(255) NOT NULL, email VARCHAR(255) NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE TABLE session (id SERIAL NOT NULL, sess_id VARCHAR(128) NOT NULL, sess_data BYTEA NOT NULL, sess_lifetime INT NOT NULL, sess_time INT NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE TABLE share (id SERIAL NOT NULL, sid INT NOT NULL, owner VARCHAR(255) NOT NULL, calendar VARCHAR(255) NOT NULL, share_with VARCHAR(255) NOT NULL, options TEXT NOT NULL, rw BOOLEAN NOT NULL, PRIMARY KEY(id))');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE SCHEMA public');
        $this->addSql('DROP TABLE preference');
        $this->addSql('DROP TABLE principal');
        $this->addSql('DROP TABLE session');
        $this->addSql('DROP TABLE share');
    }
}
