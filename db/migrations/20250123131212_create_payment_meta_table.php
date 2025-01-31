<?php

use Phinx\Migration\AbstractMigration;

class CreatePaymentMetaTable extends AbstractMigration
{
    public function change()
    {
        $table = $this->table('payment_meta', ['id' => false, 'primary_key' => ['id']]);
        $table->addColumn('id', 'integer', ['identity' => true, 'signed' => false,'null'=>false])
              ->addColumn('user_id', 'integer', ['signed' => true, 'null' => true])
              ->addColumn('payment_id', 'integer', ['signed' => true, 'null' => true])
              ->addColumn('meta_key', 'string', ['limit' => 50, 'null' => true])
              ->addColumn('meta_value', 'string', ['limit' => 500, 'null' => true])
              ->addColumn('created_at', 'timestamp', ['default' => 'CURRENT_TIMESTAMP', 'null' => true])
              ->addColumn('updated_at', 'timestamp', ['default' => 'CURRENT_TIMESTAMP', 'update' => 'CURRENT_TIMESTAMP', 'null' => true])
              ->addColumn('created_by', 'integer', ['signed' => false, 'null' => true])
              ->addColumn('updated_by', 'integer', ['signed' => false, 'null' => true])
              ->addIndex(['id'], ['unique' => true])
              ->create();
    }
}