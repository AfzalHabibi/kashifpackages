<?php
use Phinx\Migration\AbstractMigration;

class CreateAttendanceTable extends AbstractMigration
{
    public function change()
    {
        $table = $this->table('attendance', ['id' => false, 'primary_key' => ['id']]);
        $table->addColumn('id', 'integer', ['identity' => true])
              ->addColumn('employee_id', 'integer', ['limit' => 11])
              ->addColumn('date', 'date')
              ->addColumn('status', 'enum', ['values' => ['present', 'absent', 'leave'], 'default' => 'present'])
              ->addColumn('check_in', 'time', ['null' => true])
              ->addColumn('check_out', 'time', ['null' => true])
              ->addColumn('created_by', 'integer', ['limit' => 11])
              ->addColumn('updated_by', 'integer', ['null' => true, 'limit' => 11])
              ->addTimestamps()
              ->create();
    }
}
