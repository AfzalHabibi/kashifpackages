<?php

use Phinx\Migration\AbstractMigration;

class CreateHolidaysTable extends AbstractMigration
{
    public function change()
    {
        $table = $this->table('holidays', ['id' => false, 'primary_key' => ['id']]);
        $table->addColumn('id', 'integer', ['identity' => true])
              ->addColumn('start_date', 'date')
              ->addColumn('end_date', 'date')
              ->addColumn('title', 'string', ['limit' => 255])
              ->addColumn('description', 'text', ['null' => true])
              ->addColumn('created_by', 'integer', ['limit' => 11])
              ->addColumn('updated_by', 'integer', ['null' => true, 'limit' => 11])
              ->addTimestamps()
              ->create();
    }
}
