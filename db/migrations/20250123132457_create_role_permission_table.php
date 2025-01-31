<?php

use Phinx\Migration\AbstractMigration;

class CreateRolePermissionTable extends AbstractMigration
{
    public function change()
    {
        $table = $this->table('role_permission', ['id' => false, 'primary_key' => ['id']]);
        $table->addColumn('id', 'integer', ['identity' => true, 'signed' => false,'null'=>false])
              ->addColumn('role_id', 'integer', ['signed' => false, 'null' => true])
              ->addColumn('permission_id', 'integer', ['signed' => false, 'null' => true])
              ->create();
    }
}