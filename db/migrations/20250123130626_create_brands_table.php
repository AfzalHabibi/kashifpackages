<?php

use Phinx\Migration\AbstractMigration;

class CreateBrandsTable extends AbstractMigration
{
    public function change()
    {
        $table = $this->table('brands', ['id' => false, 'primary_key' => ['brandId']]);
        $table->addColumn('brandId', 'integer', ['identity' => true, 'signed' => false,'null'=>false])
              ->addColumn('brandName', 'string', ['limit' => 255, 'null' => true])
              ->addColumn('created_at', 'timestamp', ['default' => 'CURRENT_TIMESTAMP', 'null' => true])
              ->addColumn('updated_at', 'timestamp', ['default' => 'CURRENT_TIMESTAMP', 'update' => 'CURRENT_TIMESTAMP', 'null' => true])
              ->addColumn('created_by', 'integer', ['signed' => false, 'null' => true])
              ->addColumn('updated_by', 'integer', ['signed' => false, 'null' => true])
              ->addIndex(['brandId'], ['unique' => true])
              ->create();
    }
}