<?php

use Phinx\Migration\AbstractMigration;

class CreateProductionPlanItemsTable extends AbstractMigration
{
    public function change()
    {
        $table = $this->table('production_plan_items', ['id' => false, 'primary_key' => ['production_plan_item_id']]);
        $table->addColumn('production_plan_item_id', 'integer', ['identity' => true, 'signed' => false, 'null' => false])
              ->addColumn('production_plan_id', 'integer', ['null' => false])
              ->addColumn('raw_product_id', 'integer', ['null' => false])
              ->addColumn('quantity_required', 'decimal', ['precision' => 10, 'scale' => 2, 'null' => true])
              ->addColumn('unit', 'string', ['limit' => 20, 'null' => true])
              ->addColumn('created_by', 'integer', ['null' => true])
              ->addColumn('updated_by', 'integer', ['null' => true])
              ->addColumn('created_at', 'datetime', ['default' => 'CURRENT_TIMESTAMP'])
              ->addColumn('updated_at', 'datetime', ['default' => 'CURRENT_TIMESTAMP', 'update' => 'CURRENT_TIMESTAMP'])
              ->addIndex(['production_plan_id'])
              ->addIndex(['raw_product_id'])
              ->create();
    }
}
