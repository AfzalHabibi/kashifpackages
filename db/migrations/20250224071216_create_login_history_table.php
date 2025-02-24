<?php

use Phinx\Migration\AbstractMigration;

class CreateLoginHistoryTable extends AbstractMigration
{
    public function up()
    {
        $table = $this->table('login_history');
        $table->addColumn('user_id', 'integer', ['null' => false])
              ->addColumn('login_time', 'datetime', ['default' => 'CURRENT_TIMESTAMP'])
              ->addColumn('ip_address', 'string', ['limit' => 50, 'null' => true])
              ->addColumn('user_agent', 'text', ['null' => true])
              ->addColumn('logout_time', 'datetime', ['null' => true, 'default' => null])
              ->create();
    }

    public function down()
    {
        $this->table('login_history')->drop()->save();
    }
}
