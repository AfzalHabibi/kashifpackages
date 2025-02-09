<?php

use Phinx\Migration\AbstractMigration;

class CreateQuotationItemsTable extends AbstractMigration
{
    public function change()
    {
        $table = $this->table('quotationitems', ['id' => false, 'primary_key' => ['quotationItemId']]);
        $table->addColumn('quotationItemId', 'integer', ['identity' => true, 'signed' => false, 'null' => false])
              ->addColumn('quotationId', 'integer', ['signed' => false, 'null' => true]) // Reference to quotation
              ->addColumn('productId', 'integer', ['signed' => false, 'null' => true]) // Product reference
              ->addColumn('customer_id', 'integer', ['signed' => true, 'null' => true]) // Customer reference
              ->addColumn('sale_price', 'decimal', ['precision' => 50, 'scale' => 2, 'null' => true]) // Price per unit
              ->addColumn('quantity', 'decimal', ['precision' => 50, 'scale' => 2, 'null' => true]) // Price per unit
              ->addColumn('subTotal', 'decimal', ['precision' => 50, 'scale' => 2, 'signed' => true, 'null' => true]) // Subtotal (quantity * sale_price)
              ->addColumn('p_desc', 'string', ['limit' => 1000, 'null' => true]) // Product description
              ->addColumn('created_at', 'timestamp', ['default' => 'CURRENT_TIMESTAMP', 'null' => true])
              ->addColumn('updated_at', 'timestamp', ['default' => 'CURRENT_TIMESTAMP', 'update' => 'CURRENT_TIMESTAMP', 'null' => true])
              ->addColumn('created_by', 'integer', ['signed' => false, 'null' => true])
              ->addColumn('updated_by', 'integer', ['signed' => false, 'null' => true])
              ->addIndex(['quotationItemId'], ['unique' => true]) // Ensure uniqueness for quotationItemId
              ->create();
    }
}
