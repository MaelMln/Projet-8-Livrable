<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20251205095500 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add password and roles fields to Employee';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE employee ADD password VARCHAR(255) NOT NULL');
        $this->addSql('ALTER TABLE employee ADD roles JSON NOT NULL');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE employee DROP password');
        $this->addSql('ALTER TABLE employee DROP roles');
    }
}
