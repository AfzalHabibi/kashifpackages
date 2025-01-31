<?php

use Phinx\Migration\AbstractMigration;

class CreateOrdersTable extends AbstractMigration
{
    public function change()
    {
        $table = $this->table('orders', ['id' => false, 'primary_key' => ['orderId']]);
        $table->addColumn('orderId', 'integer', ['identity' => true, 'signed' => false,'null'=>false])
              ->addColumn('invoiceNumber', 'integer', ['signed' => false, 'default' => 266])
              ->addColumn('order_date', 'timestamp', ['default' => 'CURRENT_TIMESTAMP', 'null' => true])
              ->addColumn('delivery_date', 'date', ['null' => true])
              ->addColumn('description', 'string', ['limit' => 1000, 'null' => true])
              ->addColumn('gate_pass', 'integer', ['signed' => false, 'null' => true])
              ->addColumn('gross_amount', 'integer', ['signed' => false, 'null' => true])
              ->addColumn('credit', 'integer', ['signed' => false, 'null' => true])
              ->addColumn('balance', 'integer', ['signed' => false, 'null' => true])
              ->addColumn('orderStatus', 'string', ['limit' => 10, 'default' => 'pending'])
              ->addColumn('paymentStatus', 'string', ['limit' => 11, 'default' => 'pending'])
              ->addColumn('customer_id', 'integer', ['signed' => false, 'null' => true])
              ->addColumn('purchase_order', 'string', ['limit' => 20, 'null' => true])
              ->addColumn('created_at', 'timestamp', ['default' => 'CURRENT_TIMESTAMP', 'null' => true])
              ->addColumn('updated_at', 'timestamp', ['default' => 'CURRENT_TIMESTAMP', 'update' => 'CURRENT_TIMESTAMP', 'null' => true])
              ->addColumn('created_by', 'integer', ['signed' => false, 'null' => true])
              ->addColumn('updated_by', 'integer', ['signed' => false, 'null' => true])
              ->addIndex(['orderId'], ['unique' => true])
              ->create();
    }
}