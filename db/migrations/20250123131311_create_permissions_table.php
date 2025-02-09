<?php

use Phinx\Migration\AbstractMigration;

class CreatePermissionsTable extends AbstractMigration
{
    public function change()
    {
        $table = $this->table('permissions', ['id' => false, 'primary_key' => ['id']]);
        $table->addColumn('id', 'integer', ['identity' => true, 'signed' => false,'null'=>false])
              ->addColumn('name', 'string', ['limit' => 100, 'null' => true])
              ->addIndex(['id'], ['unique' => true])
              ->create();
    }
}