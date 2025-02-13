<?php

use Phinx\Migration\AbstractMigration;

class CreateOrderItemsTable extends AbstractMigration
{
    public function change()
    {
        $table = $this->table('order_items', ['id' => false, 'primary_key' => ['order_item_id']]);
        $table->addColumn('order_item_id', 'integer', ['identity' => true, 'signed' => false,'null'=>false])
              ->addColumn('order_id', 'integer', ['signed' => false, 'null' => true])
              ->addColumn('product_id', 'integer', ['signed' => false, 'null' => true])
              ->addColumn('customer_id', 'integer', ['signed' => true, 'null' => true])
              ->addColumn('sale_price', 'decimal', ['precision' => 50, 'scale' => 2, 'null' => true])
              ->addColumn('quantity', 'decimal', ['precision' => 50, 'scale' => 2, 'null' => true])
              ->addColumn('sub_total', 'decimal', ['precision' => 50, 'scale' => 2, 'null' => true])
              ->addColumn('description', 'string', ['limit' => 500, 'null' => true])
              ->addColumn('created_by', 'integer', ['signed' => false, 'null' => true])
              ->addColumn('updated_by', 'integer', ['signed' => false, 'null' => true])
              ->addColumn('created_at', 'timestamp', ['default' => 'CURRENT_TIMESTAMP', 'null' => true])
              ->addColumn('updated_at', 'timestamp', ['default' => 'CURRENT_TIMESTAMP', 'update' => 'CURRENT_TIMESTAMP', 'null' => true])
              ->addIndex(['order_item_id'], ['unique' => true])
              ->create();
    }
}