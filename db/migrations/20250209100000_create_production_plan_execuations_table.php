<?php

use Phinx\Migration\AbstractMigration;

class CreateProductionPlanExecuationsTable extends AbstractMigration
{
    public function change()
    {
        $table = $this->table('production_plan_execuations', ['id' => false, 'primary_key' => ['production_plan_execuation_id']]);
        $table
            ->addColumn('production_plan_execuation_id', 'integer', ['identity' => true, 'signed' => false, 'null' => false])
            ->addColumn('production_plan_id', 'integer', ['signed' => false, 'null' => true])
            ->addColumn('execution_date', 'date', ['null' => true])
            ->addColumn('status', 'string', ['limit' => 20, 'default' => 'pending'])
            ->addColumn('description', 'text', ['null' => true])
            ->addColumn('created_by', 'integer', ['signed' => false, 'null' => true])
            ->addColumn('updated_by', 'integer', ['signed' => false, 'null' => true])
            ->addColumn('created_at', 'timestamp', ['default' => 'CURRENT_TIMESTAMP', 'null' => true])
            ->addColumn('updated_at', 'timestamp', ['default' => 'CURRENT_TIMESTAMP', 'update' => 'CURRENT_TIMESTAMP', 'null' => true])
            ->create();
    }
}
