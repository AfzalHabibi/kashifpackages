<?php

use Phinx\Migration\AbstractMigration;

class CreateExpensesTable extends AbstractMigration
{
    public function change()
    {
        $table = $this->table('expenses', ['id' => false, 'primary_key' => ['expense_id']]);
        $table->addColumn('expense_id', 'integer', ['identity' => true, 'signed' => false,'null'=>false])
              ->addColumn('expense_date', 'timestamp', ['default' => 'CURRENT_TIMESTAMP', 'null' => true])
              ->addColumn('expense_category_id', 'integer', ['signed' => false,'null' => true])
              ->addColumn('description', 'string', ['limit' => 500, 'null' => true])
              ->addColumn('expense_amount', 'decimal', ['precision' => 50, 'scale' => 2, 'null' => true])
              ->addColumn('created_by', 'integer', ['signed' => false, 'null' => true])
              ->addColumn('updated_by', 'integer', ['signed' => false, 'null' => true])
              ->addColumn('created_at', 'timestamp', ['default' => 'CURRENT_TIMESTAMP', 'null' => true])
              ->addColumn('updated_at', 'timestamp', ['default' => 'CURRENT_TIMESTAMP', 'update' => 'CURRENT_TIMESTAMP', 'null' => true])
              ->addIndex(['expense_id'], ['unique' => true])
              ->create();
    }
}
