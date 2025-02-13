<?php

use Phinx\Migration\AbstractMigration;

class CreateProductsTable extends AbstractMigration
{
    public function change()
    {
        $table = $this->table('products', ['id' => false, 'primary_key' => ['product_id']]);
        $table->addColumn('product_id', 'integer', ['identity' => true, 'signed' => false,'null'=>false])
              ->addColumn('product_name', 'string', ['limit' => 50, 'null' => true])
              ->addColumn('description', 'text', ['null' => true])
              ->addColumn('product_features', 'text', ['null' => true])
              ->addColumn('sale_price', 'decimal', ['precision' => 50, 'scale' => 2, 'default' => 0.00])
              ->addColumn('purchase_price', 'decimal', ['precision' => 50, 'scale' => 2, 'default' => 0.00])
              ->addColumn('product_type', 'string', ['limit' => 20, 'null' => true])
              ->addColumn('qty_unit', 'string', ['limit' => 20, 'null' => true])
              ->addColumn('quantity', 'decimal', ['precision' => 50, 'scale' => 2, 'default' => 0.00])
              ->addColumn('size', 'integer', ['default' => 1])
              ->addColumn('ply', 'string', ['limit' => 20, 'null' => true])
              ->addColumn('product_image', 'string', ['limit' => 255, 'null' => true])
              ->addColumn('featured', 'boolean', ['null' => true])
              ->addColumn('brand_id', 'integer', ['null' => true])
              ->addColumn('sale_count', 'integer', ['null' => true])
              ->addColumn('purchase_count', 'integer', ['null' => true])
              ->addColumn('sale_able', 'boolean', ['default' => 0])
              ->addColumn('purchase_able', 'boolean', ['default' => 0])
              ->addColumn('created_by', 'integer', ['signed' => false, 'null' => true])
              ->addColumn('updated_by', 'integer', ['signed' => false, 'null' => true])
              ->addColumn('created_at', 'timestamp', ['default' => 'CURRENT_TIMESTAMP', 'null' => true])
              ->addColumn('updated_at', 'timestamp', ['default' => 'CURRENT_TIMESTAMP', 'update' => 'CURRENT_TIMESTAMP', 'null' => true])
              ->addIndex(['product_id'], ['unique' => true])
              ->create();
    }
}