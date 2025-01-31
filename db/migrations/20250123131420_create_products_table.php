<?php

use Phinx\Migration\AbstractMigration;

class CreateProductsTable extends AbstractMigration
{
    public function change()
    {
        $table = $this->table('products', ['id' => false, 'primary_key' => ['productId']]);
        $table->addColumn('productId', 'integer', ['identity' => true, 'signed' => false,'null'=>false])
              ->addColumn('productName', 'string', ['limit' => 11, 'null' => true])
              ->addColumn('description', 'text', ['null' => true])
              ->addColumn('productFeatures', 'text', ['null' => true])
              ->addColumn('sale_price', 'decimal', ['precision' => 10, 'scale' => 2, 'default' => 0.00])
              ->addColumn('purchase_price', 'decimal', ['precision' => 10, 'scale' => 2, 'default' => 0.00])
              ->addColumn('productType', 'string', ['limit' => 11, 'null' => true])
              ->addColumn('qtyUnit', 'string', ['limit' => 11, 'null' => true])
              ->addColumn('quantity', 'decimal', ['precision' => 10, 'scale' => 2, 'default' => 0.00])
              ->addColumn('size', 'integer', ['default' => 1])
              ->addColumn('ply', 'string', ['limit' => 255, 'null' => true])
              ->addColumn('viewCount', 'integer', ['null' => true])
              ->addColumn('productImage', 'string', ['limit' => 255, 'null' => true])
              ->addColumn('featured', 'boolean', ['null' => true])
              ->addColumn('brandId', 'integer', ['null' => true])
              ->addColumn('created_at', 'timestamp', ['default' => 'CURRENT_TIMESTAMP', 'null' => true])
              ->addColumn('updated_at', 'timestamp', ['default' => 'CURRENT_TIMESTAMP', 'update' => 'CURRENT_TIMESTAMP', 'null' => true])
              ->addColumn('created_by', 'integer', ['signed' => false, 'null' => true])
              ->addColumn('updated_by', 'integer', ['signed' => false, 'null' => true])
              ->addColumn('sale_able', 'boolean', ['default' => 0])
              ->addColumn('purchase_able', 'boolean', ['default' => 0])
              ->addIndex(['productId'], ['unique' => true])
              ->create();
    }
}