<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251018145304 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE stocks DROP FOREIGN KEY FK_56F798053B69A9AF');
        $this->addSql('DROP INDEX IDX_56F798053B69A9AF ON stocks');
        $this->addSql('ALTER TABLE stocks ADD unit_cost NUMERIC(10, 2) NOT NULL, ADD remarks LONGTEXT DEFAULT NULL, ADD status VARCHAR(255) NOT NULL, DROP cost_price, DROP total_cost, DROP created_at, DROP updated_at, CHANGE variant_id product_variant_id INT NOT NULL, CHANGE expiration_date expiry_date DATETIME DEFAULT NULL');
        $this->addSql('ALTER TABLE stocks ADD CONSTRAINT FK_56F79805A80EF684 FOREIGN KEY (product_variant_id) REFERENCES product_variants (id)');
        $this->addSql('CREATE INDEX IDX_56F79805A80EF684 ON stocks (product_variant_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE stocks DROP FOREIGN KEY FK_56F79805A80EF684');
        $this->addSql('DROP INDEX IDX_56F79805A80EF684 ON stocks');
        $this->addSql('ALTER TABLE stocks ADD total_cost NUMERIC(10, 2) NOT NULL, ADD created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', ADD updated_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', DROP remarks, DROP status, CHANGE product_variant_id variant_id INT NOT NULL, CHANGE unit_cost cost_price NUMERIC(10, 2) NOT NULL, CHANGE expiry_date expiration_date DATETIME DEFAULT NULL');
        $this->addSql('ALTER TABLE stocks ADD CONSTRAINT FK_56F798053B69A9AF FOREIGN KEY (variant_id) REFERENCES product_variants (id) ON UPDATE NO ACTION ON DELETE NO ACTION');
        $this->addSql('CREATE INDEX IDX_56F798053B69A9AF ON stocks (variant_id)');
    }
}
