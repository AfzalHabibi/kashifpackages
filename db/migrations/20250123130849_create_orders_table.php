<?php

use Phinx\Migration\AbstractMigration;

class CreateOrdersTable extends AbstractMigration
{
    public function change()
    {
        $table = $this->table('sales', ['id' => false, 'primary_key' => ['sale_id']]);
        $table->addColumn('sale_id', 'integer', ['identity' => true, 'signed' => false,'null'=>false])
              ->addColumn('invoice_number', 'integer', ['signed' => false, 'default' => 266])
              ->addColumn('sale_date', 'timestamp', ['default' => 'CURRENT_TIMESTAMP', 'null' => true])
              ->addColumn('delivery_date', 'date', ['null' => true])
              ->addColumn('description', 'string', ['limit' => 500, 'null' => true])
              ->addColumn('gate_pass', 'string', ['limit' => 50, 'null' => true])
              ->addColumn('gross_amount', 'decimal', ['precision' => 50, 'scale' => 2, 'null' => true])
              ->addColumn('credit', 'decimal', ['precision' => 50, 'scale' => 2, 'null' => true])
              ->addColumn('balance', 'decimal', ['precision' => 50, 'scale' => 2, 'null' => true])
              ->addColumn('sale_status', 'string', ['limit' => 20, 'default' => 'pending'])
              ->addColumn('payment_status', 'string', ['limit' => 20, 'default' => 'pending'])
              ->addColumn('quotation_id', 'integer', ['signed' => false, 'null' => true])
              ->addColumn('customer_id', 'integer', ['signed' => false, 'null' => true])
              ->addColumn('purchase_order', 'string', ['limit' => 20, 'null' => true])
              ->addColumn('created_by', 'integer', ['signed' => false, 'null' => true])
              ->addColumn('updated_by', 'integer', ['signed' => false, 'null' => true])
              ->addColumn('created_at', 'timestamp', ['default' => 'CURRENT_TIMESTAMP', 'null' => true])
              ->addColumn('updated_at', 'timestamp', ['default' => 'CURRENT_TIMESTAMP', 'update' => 'CURRENT_TIMESTAMP', 'null' => true])
              ->addIndex(['sale_id'], ['unique' => true])
              ->create();
    }
}