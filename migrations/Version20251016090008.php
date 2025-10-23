<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251016090008 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // Adjust existing product_variants table to match entity changes
        // If the table already exists (created in an earlier migration), just modify the price scale
        $this->addSql('ALTER TABLE product_variants CHANGE price price NUMERIC(10, 2) NOT NULL');

        // Create stocks table
        $this->addSql('CREATE TABLE stocks (id INT AUTO_INCREMENT NOT NULL, supplier_id INT NOT NULL, variant_id INT NOT NULL, quantity INT NOT NULL, cost_price NUMERIC(10, 2) NOT NULL, total_cost NUMERIC(10, 2) NOT NULL, date_received DATETIME NOT NULL, expiration_date DATETIME DEFAULT NULL, created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', updated_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', INDEX IDX_56F798052ADD6D8C (supplier_id), INDEX IDX_56F798053B69A9AF (variant_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE stocks ADD CONSTRAINT FK_56F798052ADD6D8C FOREIGN KEY (supplier_id) REFERENCES supplier (id)');
        $this->addSql('ALTER TABLE stocks ADD CONSTRAINT FK_56F798053B69A9AF FOREIGN KEY (variant_id) REFERENCES product_variants (id)');
    }

    public function down(Schema $schema): void
    {
        // Revert price scale change
        $this->addSql('ALTER TABLE product_variants CHANGE price price NUMERIC(10, 0) NOT NULL');

        // Drop stocks table and its foreign keys
        $this->addSql('ALTER TABLE stocks DROP FOREIGN KEY FK_56F798052ADD6D8C');
        $this->addSql('ALTER TABLE stocks DROP FOREIGN KEY FK_56F798053B69A9AF');
        $this->addSql('DROP TABLE stocks');
    }
}
