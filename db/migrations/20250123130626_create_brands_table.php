<?php

use Phinx\Migration\AbstractMigration;

class CreateBrandsTable extends AbstractMigration
{
    public function change()
    {
        $table = $this->table('brands', ['id' => false, 'primary_key' => ['brand_id']]);
        $table->addColumn('brand_id', 'integer', ['identity' => true, 'signed' => false,'null'=>false])
              ->addColumn('brand_name', 'string', ['limit' => 30, 'null' => true])
              ->addColumn('created_by', 'integer', ['signed' => false, 'null' => true])
              ->addColumn('updated_by', 'integer', ['signed' => false, 'null' => true])
              ->addColumn('created_at', 'timestamp', ['default' => 'CURRENT_TIMESTAMP', 'null' => true])
              ->addColumn('updated_at', 'timestamp', ['default' => 'CURRENT_TIMESTAMP', 'update' => 'CURRENT_TIMESTAMP', 'null' => true])
              ->addIndex(['brand_id'], ['unique' => true])
              ->create();
    }
}