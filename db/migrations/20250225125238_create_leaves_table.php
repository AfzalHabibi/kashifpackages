<?php
declare(strict_types=1);

use Phinx\Migration\AbstractMigration;

final class CreateLeavesTable extends AbstractMigration
{
    public function change(): void
    {
        $table = $this->table('leaves', ['id' => false, 'primary_key' => ['id']]);
        $table->addColumn('id', 'integer', ['identity' => true])
            ->addColumn('employee_id', 'integer')
            ->addColumn('leave_reason', 'string', ['limit' => 100])
            ->addColumn('start_date', 'date', ['null' => true])
            ->addColumn('end_date', 'date', ['null' => true])
            ->addColumn('status', 'enum', ['values' => ['pending', 'approved', 'rejected'], 'default' => 'pending'])
            ->addColumn('created_by', 'integer', ['limit' => 11])
            ->addColumn('updated_by', 'integer', ['null' => true, 'limit' => 11])
            ->addTimestamps()
            ->create();
    }
}
