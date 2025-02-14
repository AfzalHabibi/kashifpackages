<?php

use Phinx\Migration\AbstractMigration;

class CreateProductionPlansTable extends AbstractMigration
{
    public function change()
    {
        $table = $this->table('production_plans', ['id' => false, 'primary_key' => ['production_plan_id']]);
        $table->addColumn('production_plan_id', 'integer', ['identity' => true, 'signed' => false, 'null' => false])
              ->addColumn('product_id', 'integer', ['null' => true])
              ->addColumn('name', 'string', ['limit' => 100, 'null' => true])
              ->addColumn('description', 'text', ['null' => true])
              ->addColumn('status', 'string', ['limit' => 20, 'default' => 'active'])
              ->addColumn('created_by', 'integer', ['null' => true])
              ->addColumn('updated_by', 'integer', ['null' => true])
              ->addColumn('created_at', 'datetime', ['default' => 'CURRENT_TIMESTAMP'])
              ->addColumn('updated_at', 'datetime', ['default' => 'CURRENT_TIMESTAMP', 'update' => 'CURRENT_TIMESTAMP'])
              ->addIndex(['product_id'])
              ->create();
    }
}
