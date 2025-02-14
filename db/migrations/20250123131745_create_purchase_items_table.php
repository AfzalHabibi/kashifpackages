<?php

use Phinx\Migration\AbstractMigration;

class Createpurchase_itemsTable extends AbstractMigration
{
    public function change()
    {
        $table = $this->table('purchase_items', ['id' => false, 'primary_key' => ['id']]);
        $table->addColumn('id', 'integer', ['identity' => true, 'signed' => false,'null'=>false])
              ->addColumn('purchaseId', 'integer', ['null' => true])
              ->addColumn('product_id', 'integer', ['null' => true])
              ->addColumn('customer_id', 'integer', ['null' => true])
              ->addColumn('purchase_price', 'decimal', ['precision' => 50, 'scale' => 2, 'null' => true])
              ->addColumn('quantity', 'decimal', ['precision' => 50, 'scale' => 2, 'null' => true])
              ->addColumn('sub_total', 'decimal', ['precision' => 50, 'scale' => 2, 'null' => true])
              ->addColumn('description', 'string', ['limit' => 500, 'default' => 'pending'])
              ->addColumn('created_by', 'integer', ['signed' => false, 'null' => true])
              ->addColumn('updated_by', 'integer', ['signed' => false, 'null' => true])
              ->addColumn('created_at', 'timestamp', ['default' => 'CURRENT_TIMESTAMP', 'null' => true])
              ->addColumn('updated_at', 'timestamp', ['default' => 'CURRENT_TIMESTAMP', 'update' => 'CURRENT_TIMESTAMP', 'null' => true])
              ->addIndex(['id'], ['unique' => true])
              ->create();
    }
}