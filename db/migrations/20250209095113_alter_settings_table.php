<?php

use Phinx\Migration\AbstractMigration;

class AlterSettingsTable extends AbstractMigration
{
    public function change()
    {
        $table = $this->table('settings');

        // Ensure `var_name` is NOT NULL before making it unique
        $table->changeColumn('var_name', 'string', ['limit' => 32, 'null' => false]);

        // Add unique constraint on `var_name`
        $table->addIndex(['var_name'], ['unique' => true, 'name' => 'idx_unique_var_name'])
              ->update();
    }
}
