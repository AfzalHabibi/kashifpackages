<?php

use Phinx\Migration\AbstractMigration;

class CreatePaymentsTable extends AbstractMigration
{
    public function change()
    {
        $table = $this->table('payments', ['id' => false, 'primary_key' => ['payment_id']]);
        $table->addColumn('payment_id', 'integer', ['identity' => true, 'signed' => false,'null'=>false])
              ->addColumn('payment_user_id', 'string', ['limit' => 255, 'null' => true])
              ->addColumn('customer_id', 'integer', ['signed' => true, 'null' => true])
              ->addColumn('payment_category_id', 'integer', ['signed' => true, 'null' => true])
              ->addColumn('payment_type', 'integer', ['default' => 0, 'comment' => '0 income, 1 expense'])
              ->addColumn('payment_status', 'integer', ['default' => 1, 'comment' => '0 not paid, 1 paid'])
              ->addColumn('payment_date', 'date', ['null' => true])
              ->addColumn('payment_amount', 'string', ['limit' => 200, 'null' => true])
              ->addColumn('payment_description', 'string', ['limit' => 255, 'null' => true])
              ->addColumn('created_at', 'timestamp', ['default' => 'CURRENT_TIMESTAMP', 'null' => true])
              ->addColumn('updated_at', 'timestamp', ['default' => 'CURRENT_TIMESTAMP', 'update' => 'CURRENT_TIMESTAMP', 'null' => true])
              ->addColumn('created_by', 'integer', ['signed' => false, 'null' => true])
              ->addColumn('updated_by', 'integer', ['signed' => false, 'null' => true])
              ->addIndex(['payment_id'], ['unique' => true])
              ->create();
    }
}