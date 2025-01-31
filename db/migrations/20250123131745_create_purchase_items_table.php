<?php

use Phinx\Migration\AbstractMigration;

class CreatePurchaseItemsTable extends AbstractMigration
{
    public function change()
    {
        $table = $this->table('purchaseitems', ['id' => false, 'primary_key' => ['id']]);
        $table->addColumn('id', 'integer', ['identity' => true, 'signed' => false,'null'=>false])
              ->addColumn('purchaseId', 'integer', ['null' => true])
              ->addColumn('productId', 'integer', ['null' => true])
              ->addColumn('customer_id', 'integer', ['null' => true])
              ->addColumn('purchase_price', 'decimal', ['precision' => 10, 'scale' => 2, 'null' => true])
              ->addColumn('quantity', 'integer', ['null' => true])
              ->addColumn('subTotal', 'integer', ['null' => true])
              ->addColumn('p_desc', 'text', ['null' => true])
              ->addColumn('created_at', 'timestamp', ['default' => 'CURRENT_TIMESTAMP', 'null' => true])
              ->addColumn('updated_at', 'timestamp', ['default' => 'CURRENT_TIMESTAMP', 'update' => 'CURRENT_TIMESTAMP', 'null' => true])
              ->addColumn('created_by', 'integer', ['signed' => false, 'null' => true])
              ->addColumn('updated_by', 'integer', ['signed' => false, 'null' => true])
              ->addIndex(['id'], ['unique' => true])
              ->create();
    }
}