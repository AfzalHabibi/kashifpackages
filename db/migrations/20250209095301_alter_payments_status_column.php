<?php

use Phinx\Migration\AbstractMigration;
class AlterPaymentsStatusColumn extends AbstractMigration
{
    public function change()
    {
        //change from enum to string
        $table = $this->table('payments');
        $table->changeColumn('status', 'string', ['limit' => 255])
              ->update();
    }
}
