<?php

use Phinx\Migration\AbstractMigration;

class CreateRolesTable extends AbstractMigration
{
    public function change()
    {
        $table = $this->table('roles', ['id' => false, 'primary_key' => ['id']]);
        $table->addColumn('id', 'integer', ['identity' => true, 'signed' => false,'null'=>false])
              ->addColumn('name', 'string', ['limit' => 50, 'null' => true])
              ->addColumn('description', 'string', ['limit' => 500, 'default' => 'pending'])
              ->addColumn('created_at', 'timestamp', ['default' => 'CURRENT_TIMESTAMP', 'null' => true])
              ->addColumn('updated_at', 'timestamp', ['default' => 'CURRENT_TIMESTAMP', 'update' => 'CURRENT_TIMESTAMP', 'null' => true])
              ->addColumn('created_by', 'integer', ['signed' => false, 'null' => true])
              ->addColumn('updated_by', 'integer', ['signed' => false, 'null' => true])
              ->addIndex(['id'], ['unique' => true])
              ->create();
    }
}