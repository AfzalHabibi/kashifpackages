<?php

use Phinx\Migration\AbstractMigration;

class CreateQuotationItemsTable extends AbstractMigration
{
    public function change()
    {
        $table = $this->table('quotation_items', ['id' => false, 'primary_key' => ['quotation_item_id']]);
        $table->addColumn('quotation_item_id', 'integer', ['identity' => true, 'signed' => false, 'null' => false])
              ->addColumn('quotation_id', 'integer', ['signed' => false, 'null' => true]) // Reference to quotation
              ->addColumn('product_id', 'integer', ['signed' => false, 'null' => true]) // Product reference
              ->addColumn('customer_id', 'integer', ['signed' => true, 'null' => true]) // Customer reference
              ->addColumn('sale_price', 'decimal', ['precision' => 50, 'scale' => 2, 'null' => true]) // Price per unit
              ->addColumn('quantity', 'decimal', ['precision' => 50, 'scale' => 2, 'null' => true]) // Price per unit
              ->addColumn('sub_total', 'decimal', ['precision' => 50, 'scale' => 2, 'signed' => true, 'null' => true]) // Subtotal (quantity * sale_price)
              ->addColumn('description', 'string', ['limit' => 1000, 'null' => true]) // Product description
              ->addColumn('created_by', 'integer', ['signed' => false, 'null' => true])
              ->addColumn('updated_by', 'integer', ['signed' => false, 'null' => true])
              ->addColumn('created_at', 'timestamp', ['default' => 'CURRENT_TIMESTAMP', 'null' => true])
              ->addColumn('updated_at', 'timestamp', ['default' => 'CURRENT_TIMESTAMP', 'update' => 'CURRENT_TIMESTAMP', 'null' => true])
              ->addIndex(['quotation_item_id'], ['unique' => true]) // Ensure uniqueness for quotation_item_id
              ->create();
    }
}
