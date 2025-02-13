<?php

use Phinx\Migration\AbstractMigration;

class CreateDeliveryChallansTable extends AbstractMigration
{
  public function change()
  {
    $table = $this->table('delivery_challans', ['id' => false, 'primary_key' => ['delivery_challan_id']]);
    $table
      ->addColumn('delivery_challan_id', 'integer', ['identity' => true, 'signed' => false, 'null' => false]) // Fixed: Added 'identity' => true
      ->addColumn('order_id', 'integer', ['signed' => false, 'null' => true])
      ->addColumn('challan_date', 'timestamp', ['default' => 'CURRENT_TIMESTAMP', 'null' => true])
      ->addColumn('delivery_status', 'string', ['limit' => 20, 'null' => true])
      ->addColumn('description', 'text', ['null' => true])
      ->addColumn('created_by', 'integer', ['signed' => false, 'null' => true])
      ->addColumn('updated_by', 'integer', ['signed' => false, 'null' => true])
      ->addColumn('created_at', 'timestamp', ['default' => 'CURRENT_TIMESTAMP', 'null' => true])
      ->addColumn('updated_at', 'timestamp', ['default' => 'CURRENT_TIMESTAMP', 'update' => 'CURRENT_TIMESTAMP', 'null' => true])
      ->addIndex(['delivery_challan_id'], ['unique' => true])
      ->create();
  }
}
