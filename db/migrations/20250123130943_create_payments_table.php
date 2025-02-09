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
            ->addColumn('payment_type', 'enum', [
                'values' => ['sale', 'purchase'],
                'null' => false
            ])
            ->addColumn('payment_date', 'datetime', [
                'null' => true
            ])
            ->addColumn('amount', 'decimal', [
                'precision' => 50,
                'scale' => 2,
                'null' => false
            ])
            ->addColumn('payment_method', 'enum', [
                'values' => ['cash', 'online_transfer', 'bank_transfer', 'other'],
                'null' => false
            ])
            ->addColumn('reference_number', 'string', [
                'limit' => 255,
                'null' => true
            ])
            ->addColumn('status', 'enum', [
                'values' => ['pending', 'paid', 'due'],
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
            ->addColumn('payment_direction', 'enum', [
                'values' => ['debit', 'credit'],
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
            ->addColumn('created_at', 'timestamp', [
                'default' => 'CURRENT_TIMESTAMP',
                'null' => false
            ])
            ->addColumn('updated_at', 'timestamp', [
                'default' => 'CURRENT_TIMESTAMP',
                'null' => false,
                'update' => 'CURRENT_TIMESTAMP'
            ])
            ->addColumn('created_by', 'integer', [
                'signed' => false,
                'null' => true
            ])
            ->addColumn('updated_by', 'integer', [
                'signed' => false,
                'null' => true
            ])
            ->create();
    }
}
