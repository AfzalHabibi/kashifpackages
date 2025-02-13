<?php

use Phinx\Migration\AbstractMigration;

class CreateSettingsTable extends AbstractMigration
{
    public function change()
    {
        $table = $this->table('settings', ['id' => false, 'primary_key' => ['id']]);
        $table->addColumn('id', 'integer', ['identity' => true, 'signed' => false,'null'=>false])
              ->addColumn('var_name', 'string', ['limit' => 32, 'null' => false])
              ->addColumn('var_value', 'string', ['limit' => 100, 'null' => true])
              ->addColumn('group', 'string', ['limit' => 55, 'null' => true])
              ->addColumn('type', 'string', ['limit' => 15, 'null' => true])
              ->addColumn('options', 'string', ['limit' => 255, 'null' => true])
              ->addColumn('created_by', 'integer', ['signed' => false, 'null' => true])
              ->addColumn('updated_by', 'integer', ['signed' => false, 'null' => true])
              ->addColumn('created_at', 'timestamp', ['default' => 'CURRENT_TIMESTAMP', 'null' => true])
              ->addColumn('updated_at', 'timestamp', ['default' => 'CURRENT_TIMESTAMP', 'update' => 'CURRENT_TIMESTAMP', 'null' => true])
              //var_name should be unique
                ->addIndex(['var_name'], ['unique' => true, 'name' => 'idx_unique_var_name'])
              ->create();
    }
}