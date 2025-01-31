<?php

use Phinx\Migration\AbstractMigration;

class CreateQuotationsTable extends AbstractMigration
{
    public function change()
    {
        $table = $this->table('quotations', ['id' => false, 'primary_key' => ['quotationId']]);
        $table->addColumn('quotationId', 'integer', ['identity' => true, 'signed' => false,'null'=>false])
              ->addColumn('orderId', 'integer', ['signed' => false, 'null' => true])
              ->addColumn('quotationNumber', 'integer', ['signed' => false, 'null' => true])
              ->addColumn('quotationDate', 'date', ['null' => true])
              ->addColumn('description', 'string', ['limit' => 1000, 'null' => true, 'collation' => 'utf8mb4_unicode_ci'])
              ->addColumn('totalAmount', 'decimal', ['precision' => 10, 'scale' => 2, 'signed' => false, 'null' => true])
              ->addColumn('status', 'enum', ['values' => ['pending', 'approved', 'rejected'], 'default' => 'pending'])
              ->addColumn('created_at', 'timestamp', ['default' => 'CURRENT_TIMESTAMP', 'null' => true])
              ->addColumn('updated_at', 'timestamp', ['default' => 'CURRENT_TIMESTAMP', 'update' => 'CURRENT_TIMESTAMP', 'null' => true])
              ->addColumn('created_by', 'integer', ['signed' => false, 'null' => true])
              ->addColumn('updated_by', 'integer', ['signed' => false, 'null' => true])
              ->addIndex(['quotationId'], ['unique' => true])
              ->create();
    }
}