<?php

use Phinx\Migration\AbstractMigration;

class CreateProductRecipesTable extends AbstractMigration
{
    public function change()
    {
        $table = $this->table('product_recipes', ['id' => false, 'primary_key' => ['id']]);
        $table->addColumn('id', 'integer', ['identity' => true, 'signed' => false,'null'=>false])
              ->addColumn('product_id', 'integer', ['null' => true])
              ->addColumn('child_product_id', 'integer', ['null' => true])
              ->addColumn('quantity_required', 'decimal', ['precision' => 50, 'scale' => 2, 'null' => true])
              ->addColumn('created_by', 'integer', ['null' => true])
              ->addColumn('updated_by', 'integer', ['null' => true])
              ->addColumn('created_at', 'datetime', ['default' => 'CURRENT_TIMESTAMP'])
              ->addColumn('updated_at', 'datetime', ['default' => 'CURRENT_TIMESTAMP', 'update' => 'CURRENT_TIMESTAMP'])
              ->addIndex(['product_id', 'child_product_id']) // You can add indexes for better performance
              ->create();
    }
}
