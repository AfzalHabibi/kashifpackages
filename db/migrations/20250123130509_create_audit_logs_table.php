<?php

use Phinx\Migration\AbstractMigration;

class CreateAuditLogsTable extends AbstractMigration
{
    public function change()
    {
        $table = $this->table('audit_logs', ['id' => false, 'primary_key' => ['id']]);
        $table->addColumn('id', 'integer', ['identity' => true, 'signed' => false,'null'=>false])
              ->addColumn('table_name', 'string', ['limit' => 50, 'null' => true])
              ->addColumn('row_id', 'integer', ['null' => true])
              ->addColumn('action', 'string', ['limit' => 100, 'null' => true])
              ->addColumn('prev_data', 'text', ['null' => true, 'limit' => \Phinx\Db\Adapter\MysqlAdapter::TEXT_LONG])
              ->addColumn('new_data', 'text', ['null' => true, 'limit' => \Phinx\Db\Adapter\MysqlAdapter::TEXT_LONG])
              ->addColumn('created_by', 'integer', ['signed' => false, 'null' => true])
              ->addColumn('updated_by', 'integer', ['signed' => false, 'null' => true])
              ->addColumn('created_at', 'timestamp', ['default' => 'CURRENT_TIMESTAMP', 'null' => true])
              ->addColumn('updated_at', 'timestamp', ['default' => 'CURRENT_TIMESTAMP', 'update' => 'CURRENT_TIMESTAMP', 'null' => true])
              ->addIndex(['id'], ['unique' => true])
              ->create();
    }
}