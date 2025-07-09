<?php

declare(strict_types=1);

use Phinx\Migration\AbstractMigration;

final class AddTaxesToSalesTable extends AbstractMigration
{
    /**
     * Change Method.
     *
     * Write your reversible migrations using this method.
     *
     * More information on writing migrations is available here:
     * https://book.cakephp.org/phinx/0/en/migrations.html#the-change-method
     *
     * Remember to call "create()" or "update()" and NOT "save()" when working
     * with the Table class.
     */
    public function change(): void
    {
        $table = $this->table('sales');
        $table->addColumn('sales_tax', 'float', ['default' => 18, 'null' => true])
              ->addColumn('income_tax', 'float', ['default' => 5.5, 'null' => true])
              ->addColumn('amout_with_taxes', 'float', ['null' => true])
              ->update();
    }
}
