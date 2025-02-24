<?php

use Phinx\Migration\AbstractMigration;

class CreateDepartmentsTable extends AbstractMigration
{
    public function change()
    {
        $table = $this->table('departments', ['id' => false, 'primary_key' => ['id']]);
        $table->addColumn('id', 'integer', ['identity' => true])
              ->addColumn('name', 'string', ['limit' => 255])
              ->addColumn('description', 'text', ['null' => true])
              ->addColumn('created_by', 'integer', ['limit' => 11])
              ->addColumn('updated_by', 'integer', ['null' => true, 'limit' => 11])
              ->addTimestamps()
              ->create();
    }
}
