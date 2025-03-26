<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250322144240 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE l3_paniers (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, client_id INTEGER NOT NULL, produit_id INTEGER NOT NULL, quantite INTEGER NOT NULL, CONSTRAINT FK_661EDEBD19EB6921 FOREIGN KEY (client_id) REFERENCES l3_users (id) NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT FK_661EDEBDF347EFB FOREIGN KEY (produit_id) REFERENCES l3_produits (id) NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE INDEX IDX_661EDEBD19EB6921 ON l3_paniers (client_id)');
        $this->addSql('CREATE INDEX IDX_661EDEBDF347EFB ON l3_paniers (produit_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP TABLE l3_paniers');
    }
}
