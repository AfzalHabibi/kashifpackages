<?php

use Phinx\Migration\AbstractMigration;

class CreatePaymentsTable extends AbstractMigration
{
    public function change()
    {
        $table = $this->table('payments', ['id' => false, 'primary_key' => ['payment_id']]);

        $table->addColumn('payment_id', 'integer', [
                'identity' => true,
                'signed' => false,
                'null' => false
            ])
            ->addColumn('payment_type', 'string', [
                'limit' => 100,
                'null' => true
            ])
            ->addColumn('payment_date', 'datetime', [
                'null' => true
            ])
            ->addColumn('amount', 'decimal', [
                'precision' => 50,
                'scale' => 2,
                'null' => true
            ])
            ->addColumn('payment_method', 'string', [
                'limit' => 100,
                'null' => true
            ])
            ->addColumn('reference_number', 'string', [
                'limit' => 255,
                'null' => true
            ])
            ->addColumn('status', 'string', [
                'limit' => 100,
                'null' => true
            ])
            ->addColumn('sale_id', 'integer', [
                'signed' => false,
                'null' => true
            ])
            ->addColumn('purchase_id', 'integer', [
                'signed' => false,
                'null' => true
            ])
            ->addColumn('payment_direction', 'string', [
                'limit' => 100,
                'null' => true
            ])
            ->addColumn('description', 'string', [
                'limit' => 500,
                'null' => true
            ])
            ->addColumn('customer_id', 'integer', [
                'signed' => false,
                'null' => true
            ])
            ->addColumn('created_by', 'integer', ['signed' => false, 'null' => true])
            ->addColumn('updated_by', 'integer', ['signed' => false, 'null' => true])
            ->addColumn('created_at', 'timestamp', ['default' => 'CURRENT_TIMESTAMP', 'null' => true])
            ->addColumn('updated_at', 'timestamp', ['default' => 'CURRENT_TIMESTAMP', 'update' => 'CURRENT_TIMESTAMP', 'null' => true])
            ->create();
    }
}
