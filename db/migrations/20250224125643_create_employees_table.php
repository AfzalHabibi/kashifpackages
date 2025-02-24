<?php

use Phinx\Migration\AbstractMigration;

class CreateEmployeesTable extends AbstractMigration
{
    public function change()
    {
        $table = $this->table('employees', ['id' => false, 'primary_key' => ['id']]);
        $table->addColumn('id', 'integer', ['identity' => true])
              ->addColumn('department_id', 'integer', ['limit' => 11])
              ->addColumn('name', 'string', ['limit' => 255])
              ->addColumn('email', 'string', ['limit' => 255])
              ->addColumn('phone', 'string', ['limit' => 20])
              ->addColumn('salary', 'decimal', ['precision' => 10, 'scale' => 2])
              ->addColumn('hire_date', 'date')
              ->addColumn('status', 'enum', ['values' => ['active', 'inactive'], 'default' => 'active'])
              ->addColumn('created_by', 'integer', ['limit' => 11])
              ->addColumn('updated_by', 'integer', ['null' => true, 'limit' => 11])
              ->addTimestamps()
              ->create();
    }
}
