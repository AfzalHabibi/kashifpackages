<?php

use Phinx\Migration\AbstractMigration;

class CreateInventoryLogsTable extends AbstractMigration
{
    public function change()
    {
        $table = $this->table('inventory_logs', ['id' => false, 'primary_key' => ['id']]);
        $table->addColumn('id', 'integer', ['identity' => true, 'signed' => false,'null'=>false])
              ->addColumn('row_id', 'integer', ['null' => true])
              ->addColumn('action', 'string', ['limit' => 100, 'null' => true])
              ->addColumn('description', 'string', ['limit' => 1000, 'null' => true])
              ->addColumn('message', 'string', ['limit' => 5000, 'null' => true])
              ->addColumn('qty', 'decimal', ['precision' => 50, 'scale' => 2, 'null' => true])
              ->addColumn('created_by', 'integer', ['signed' => false, 'null' => true])
              ->addColumn('updated_by', 'integer', ['signed' => false, 'null' => true])
              ->addColumn('created_at', 'timestamp', ['default' => 'CURRENT_TIMESTAMP', 'null' => true])
              ->addColumn('updated_at', 'timestamp', ['default' => 'CURRENT_TIMESTAMP', 'update' => 'CURRENT_TIMESTAMP', 'null' => true])
              ->create();
    }
}