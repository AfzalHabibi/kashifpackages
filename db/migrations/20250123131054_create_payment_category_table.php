<?php

use Phinx\Migration\AbstractMigration;

class CreatePaymentCategoryTable extends AbstractMigration
{
    public function change()
    {
        $table = $this->table('payment_category', ['id' => false, 'primary_key' => ['payment_category_id']]);
        $table->addColumn('payment_category_id', 'integer', ['identity' => true, 'signed' => false,'null'=>false])
              ->addColumn('user_id', 'string', ['limit' => 255, 'null' => true])
              ->addColumn('category_name', 'string', ['limit' => 255, 'null' => true])
              ->addColumn('category_type', 'integer', ['default' => 0, 'comment' => '0 income, 1 expense'])
              ->addColumn('created_at', 'timestamp', ['default' => 'CURRENT_TIMESTAMP', 'null' => true])
              ->addColumn('updated_at', 'timestamp', ['default' => 'CURRENT_TIMESTAMP', 'update' => 'CURRENT_TIMESTAMP', 'null' => true])
              ->addColumn('created_by', 'integer', ['signed' => false, 'null' => true])
              ->addColumn('updated_by', 'integer', ['signed' => false, 'null' => true])
              ->addIndex(['payment_category_id'], ['unique' => true])
              ->create();
    }
}