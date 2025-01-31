<?php

use Phinx\Migration\AbstractMigration;

class AddMessageColumnToInventoryLogs extends AbstractMigration
{
    public function change()
    {
        // Add 'message' column to the 'inventory_logs' table
        $table = $this->table('inventory_logs');
        $table->addColumn('message', 'text', ['null' => true])
              ->update();
    }
}
