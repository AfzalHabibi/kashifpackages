<?php

use Phinx\Migration\AbstractMigration;

class CreatePurchaseTable extends AbstractMigration
{
    public function change()
    {
        $table = $this->table('purchase', ['id' => false, 'primary_key' => ['purchase_id']]);
        $table->addColumn('purchase_id', 'integer', ['identity' => true, 'signed' => false,'null'=>false])
              ->addColumn('customer_id', 'integer', ['null' => true])
              ->addColumn('purchase_date', 'timestamp', ['default' => 'CURRENT_TIMESTAMP', 'null' => true])
              ->addColumn('purchase_title', 'string', ['limit' => 255, 'null' => true])
              ->addColumn('description', 'string', ['limit' => 1000, 'null' => true])
              ->addColumn('gate_pass', 'string', ['limit' => 20, 'null' => true])
              ->addColumn('gross_amount', 'decimal', ['precision' => 50, 'scale' => 2, 'null' => true])
              ->addColumn('credit', 'decimal', ['precision' => 50, 'scale' => 2, 'null' => true])
              ->addColumn('balance', 'decimal', ['precision' => 50, 'scale' => 2, 'null' => true])
              ->addColumn('purchase_status', 'string', ['limit' => 10, 'default' => 'pending'])
              ->addColumn('created_by', 'integer', ['signed' => false, 'null' => true])
              ->addColumn('updated_by', 'integer', ['signed' => false, 'null' => true])
              ->addColumn('created_at', 'timestamp', ['default' => 'CURRENT_TIMESTAMP', 'null' => true])
              ->addColumn('updated_at', 'timestamp', ['default' => 'CURRENT_TIMESTAMP', 'update' => 'CURRENT_TIMESTAMP', 'null' => true])
              ->addIndex(['purchase_id'], ['unique' => true])
              ->create();
    }
}