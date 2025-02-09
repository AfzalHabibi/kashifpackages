<?php

use Phinx\Migration\AbstractMigration;
class CreateExpenseCategoriesTable extends AbstractMigration
{
    public function change()
    {
        $table = $this->table('expense_categories', ['id' => false, 'primary_key' => ['exCategoryId']]);
        $table->addColumn('exCategoryId', 'integer', ['identity' => true, 'signed' => false,'null'=>false])
              ->addColumn('exCategoryName', 'string', ['limit' => 20, 'null' => true])
              ->addColumn('created_at', 'timestamp', ['default' => 'CURRENT_TIMESTAMP', 'null' => true])
              ->addColumn('updated_at', 'timestamp', ['default' => 'CURRENT_TIMESTAMP', 'update' => 'CURRENT_TIMESTAMP', 'null' => true])
              ->addColumn('created_by', 'integer', ['signed' => false, 'null' => true])
              ->addColumn('updated_by', 'integer', ['signed' => false, 'null' => true])
              ->addIndex(['exCategoryId'], ['unique' => true])
              ->create();
    }
}