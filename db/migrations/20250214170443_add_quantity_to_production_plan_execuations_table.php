<?php

use Phinx\Migration\AbstractMigration;

class AddQuantityToProductionPlanExecuationsTable extends AbstractMigration
{
    public function change()
    {
        $table = $this->table('production_plan_execuations');
        $table->addColumn('quantity', 'decimal', [
                'precision' => 10,
                'scale' => 2,
                'null' => true,
                'after' => 'execution_date'
            ])
            ->update();
    }
}
