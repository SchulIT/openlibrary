<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261204194512 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE book CHANGE receipt_date receipt_date DATETIME NOT NULL, CHANGE last_inventory_date last_inventory_date DATETIME DEFAULT NULL');
        $this->addSql('ALTER TABLE messenger_processed_messages ADD message_id VARCHAR(255) DEFAULT NULL, ADD correlation_id VARCHAR(255) DEFAULT NULL, ADD causation_id VARCHAR(255) DEFAULT NULL, ADD input JSON DEFAULT NULL, CHANGE description description LONGTEXT DEFAULT NULL, CHANGE dispatched_at dispatched_at DATETIME NOT NULL, CHANGE received_at received_at DATETIME NOT NULL, CHANGE finished_at finished_at DATETIME NOT NULL');
        $this->addSql('CREATE INDEX IDX_957F7193537A1329 ON messenger_processed_messages (message_id)');
        $this->addSql('CREATE INDEX IDX_957F71939924E382 ON messenger_processed_messages (correlation_id)');
        $this->addSql('ALTER TABLE user CHANGE idp_identifier idp_identifier BINARY(16) NOT NULL');
        $this->addSql('DROP INDEX IDX_75EA56E016BA31DB ON messenger_messages');
        $this->addSql('DROP INDEX IDX_75EA56E0E3BD61CE ON messenger_messages');
        $this->addSql('DROP INDEX IDX_75EA56E0FB7336F0 ON messenger_messages');
        $this->addSql('ALTER TABLE messenger_messages CHANGE created_at created_at DATETIME NOT NULL, CHANGE available_at available_at DATETIME NOT NULL, CHANGE delivered_at delivered_at DATETIME DEFAULT NULL');
        $this->addSql('CREATE INDEX IDX_75EA56E0FB7336F0E3BD61CE16BA31DBBF396750 ON messenger_messages (queue_name, available_at, delivered_at, id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE book CHANGE receipt_date receipt_date DATE NOT NULL, CHANGE last_inventory_date last_inventory_date DATE DEFAULT NULL');
        $this->addSql('DROP INDEX IDX_75EA56E0FB7336F0E3BD61CE16BA31DBBF396750 ON messenger_messages');
        $this->addSql('ALTER TABLE messenger_messages CHANGE created_at created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', CHANGE available_at available_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', CHANGE delivered_at delivered_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\'');
        $this->addSql('CREATE INDEX IDX_75EA56E016BA31DB ON messenger_messages (delivered_at)');
        $this->addSql('CREATE INDEX IDX_75EA56E0E3BD61CE ON messenger_messages (available_at)');
        $this->addSql('CREATE INDEX IDX_75EA56E0FB7336F0 ON messenger_messages (queue_name)');
        $this->addSql('DROP INDEX IDX_957F7193537A1329 ON messenger_processed_messages');
        $this->addSql('DROP INDEX IDX_957F71939924E382 ON messenger_processed_messages');
        $this->addSql('ALTER TABLE messenger_processed_messages DROP message_id, DROP correlation_id, DROP causation_id, DROP input, CHANGE description description VARCHAR(255) DEFAULT NULL, CHANGE dispatched_at dispatched_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', CHANGE received_at received_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', CHANGE finished_at finished_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\'');
        $this->addSql('ALTER TABLE user CHANGE idp_identifier idp_identifier BINARY(16) NOT NULL COMMENT \'(DC2Type:uuid)\'');
    }
}
