<?php
use Phinx\Migration\AbstractMigration;

class CreatePayrollTable extends AbstractMigration
{
    public function change()
    {
        $table = $this->table('payroll', ['id' => false, 'primary_key' => ['id']]);
        $table->addColumn('id', 'integer', ['identity' => true])
              ->addColumn('employee_id', 'integer', ['limit' => 11])
              ->addColumn('month', 'string', ['limit' => 10])
              ->addColumn('year', 'integer', ['limit' => 4])
              ->addColumn('basic_salary', 'decimal', ['precision' => 10, 'scale' => 2])
              ->addColumn('bonus', 'decimal', ['precision' => 10, 'scale' => 2, 'null' => true, 'default' => 0.00])
              ->addColumn('deductions', 'decimal', ['precision' => 10, 'scale' => 2, 'null' => true, 'default' => 0.00])
              ->addColumn('net_salary', 'decimal', ['precision' => 10, 'scale' => 2])
              ->addColumn('payment_date', 'date')
              ->addColumn('created_by', 'integer', ['limit' => 11])
              ->addColumn('updated_by', 'integer', ['null' => true, 'limit' => 11])
              ->addTimestamps()
              ->create();
    }
}
