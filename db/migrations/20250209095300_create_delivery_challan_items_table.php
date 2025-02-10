<?php

use Phinx\Migration\AbstractMigration;

class CreateDeliveryChallanItemsTable extends AbstractMigration
{
  public function change()
  {
    $table = $this->table('delivery_challan_items', ['id' => false, 'primary_key' => ['delivery_challan_item_id']]);
    $table
      ->addColumn('delivery_challan_item_id', 'integer', ['identity' => true, 'signed' => false, 'null' => false])
      ->addColumn('challan_id', 'integer', ['signed' => false, 'null' => true])
      ->addColumn('order_item_id', 'integer', ['null' => true])
      ->addColumn('product_id', 'integer', ['null' => true])
      ->addColumn('quantity_delivered', 'decimal', [
        'precision' => 10,
        'scale' => 2,
        'default' => 0.00,
        'null' => true
      ])
      ->addColumn('created_by', 'integer', ['signed' => false, 'null' => true])
      ->addColumn('updated_by', 'integer', ['signed' => false, 'null' => true])
      ->addColumn('created_at', 'timestamp', ['default' => 'CURRENT_TIMESTAMP', 'null' => true])
      ->addColumn('updated_at', 'timestamp', ['default' => 'CURRENT_TIMESTAMP', 'update' => 'CURRENT_TIMESTAMP', 'null' => true])
      ->create();
  }
}
