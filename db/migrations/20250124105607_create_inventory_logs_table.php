<?php

use Phinx\Migration\AbstractMigration;

class CreateInventoryLogsTable extends AbstractMigration
{
    public function change()
    {
        $table = $this->table('inventory_logs', ['id' => false, 'primary_key' => ['id']]);
        $table->addColumn('id', 'integer', ['identity' => true, 'signed' => false,'null'=>false])
              ->addColumn('table_name', 'string', ['limit' => 255, 'null' => true])
              ->addColumn('row_id', 'integer', ['null' => true])
              ->addColumn('action', 'enum', ['values' => ['create', 'update', 'delete'], 'null' => true])
              ->addColumn('description', 'string', ['limit' => 1000, 'null' => true])
              ->addColumn('prev_data', 'json', ['null' => true])
              ->addColumn('new_data', 'json', ['null' => true])
              ->addColumn('created_at', 'timestamp', ['default' => 'CURRENT_TIMESTAMP', 'null' => true])
              ->addColumn('created_by', 'integer', ['signed' => false, 'null' => true])
              ->create();
    }
}