<?php

use Phinx\Migration\AbstractMigration;

class CreateOrderItemsTable extends AbstractMigration
{
    public function change()
    {
        $table = $this->table('orderitems', ['id' => false, 'primary_key' => ['orderItemId']]);
        $table->addColumn('orderItemId', 'integer', ['identity' => true, 'signed' => false,'null'=>false])
              ->addColumn('orderId', 'integer', ['signed' => false, 'null' => true])
              ->addColumn('productId', 'integer', ['signed' => false, 'null' => true])
              ->addColumn('customer_id', 'integer', ['signed' => true, 'null' => true])
              ->addColumn('sale_price', 'decimal', ['precision' => 50, 'scale' => 2, 'null' => true])
              ->addColumn('quantity', 'decimal', ['precision' => 50, 'scale' => 2, 'null' => true])
              ->addColumn('subTotal', 'decimal', ['precision' => 50, 'scale' => 2, 'null' => true])
              ->addColumn('p_desc', 'string', ['limit' => 500, 'null' => true])
              ->addColumn('created_at', 'timestamp', ['default' => 'CURRENT_TIMESTAMP', 'null' => true])
              ->addColumn('updated_at', 'timestamp', ['default' => 'CURRENT_TIMESTAMP', 'update' => 'CURRENT_TIMESTAMP', 'null' => true])
              ->addColumn('created_by', 'integer', ['signed' => false, 'null' => true])
              ->addColumn('updated_by', 'integer', ['signed' => false, 'null' => true])
              ->addIndex(['orderItemId'], ['unique' => true])
              ->create();
    }
}