<?php

use Phinx\Migration\AbstractMigration;

class CreateQuotationsTable extends AbstractMigration
{
    public function change()
    {
        $table = $this->table('quotations', ['id' => false, 'primary_key' => ['quotation_id']]);
        $table->addColumn('quotation_id', 'integer', ['identity' => true, 'signed' => false, 'null' => false])
              ->addColumn('quotation_number', 'integer', ['signed' => false,  'null' => true]) // Default quotation number
              ->addColumn('quotation_date', 'timestamp', ['default' => 'CURRENT_TIMESTAMP', 'null' => true])
              ->addColumn('valid_until', 'date', ['null' => true]) // Date until the quotation is valid
              ->addColumn('description', 'string', ['limit' => 1000, 'null' => true])
              ->addColumn('gross_amount', 'decimal', ['precision' => 50, 'scale' => 2, 'null' => true])
              ->addColumn('credit', 'decimal', ['precision' => 50, 'scale' => 2, 'null' => true])
              ->addColumn('balance', 'decimal', ['precision' => 50, 'scale' => 2, 'null' => true])
              ->addColumn('quotation_status', 'string', ['limit' => 10, 'default' => 'pending']) // Quotation status (e.g., pending, accepted, rejected)
              ->addColumn('customer_id', 'integer', ['signed' => false, 'null' => true]) // Customer reference
              ->addColumn('created_by', 'integer', ['signed' => false, 'null' => true])
              ->addColumn('updated_by', 'integer', ['signed' => false, 'null' => true])
              ->addColumn('created_at', 'timestamp', ['default' => 'CURRENT_TIMESTAMP', 'null' => true])
              ->addColumn('updated_at', 'timestamp', ['default' => 'CURRENT_TIMESTAMP', 'update' => 'CURRENT_TIMESTAMP', 'null' => true])
              ->addIndex(['quotation_id'], ['unique' => true]) // Ensure uniqueness for quotation_id
              ->create();
    }
}
