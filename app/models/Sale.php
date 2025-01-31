<?php

class Sale extends BaseModel
{
    protected $table = 'orders'; // Name of the orders table

    /**
     * Get all sales.
     *
     * @return array
     */
    public function getAll()
    {
        return $this->GenericFetchAll("SELECT * FROM $this->table");
    }

    /**
     * Get the next order ID.
     *
     * @return int
     */
    public function getNextOrderId()
    {
        $tableStatus = $this->GenericFetchOne("SHOW TABLE STATUS LIKE '$this->table'");
        return $tableStatus['Auto_increment'];
    }
    /**
     * Get the latest invoice number.
     *
     * @return int
     */
    public function getLatestInvoiceNumber()
{
    // Fetch the default invoice number from the settings table
    $defaultInvoiceNumber = INVOICE_NUMBER; // Fallback default value
    $setting = $this->GenericFetchOne("SELECT var_value FROM settings WHERE var_name = 'invoice_number'");
    if ($setting && isset($setting['var_value'])) {
        $defaultInvoiceNumber = intval($setting['var_value']);
    }
    // Fetch the maximum invoice number from the sales table
    $result = $this->GenericFetchOne("SELECT MAX(invoiceNumber) as maxInvoice FROM $this->table");

    // Return the next invoice number
    return $result['maxInvoice'] ? $result['maxInvoice'] + 1 : $defaultInvoiceNumber;
}
    /**
     * Update the invoice number in the orders table.
     *
     * @param int $invoiceNumber
     * @return bool
     */
    public function updateInvoiceNumber($invoiceNumber)
    {
        $query = "UPDATE $this->table SET invoiceNumber = ? WHERE orderId = 1";
        $this->executeQuery($query, [$invoiceNumber]);
        return true;
    }

    /**
     * Get a sale by ID.
     *
     * @param int $id
     * @return array|null
     */
    public function getById($id)
    {
        return $this->GenericFetchOne("SELECT * FROM $this->table WHERE orderId = ?", [$id]);
    }

    /**
     * Create a new sale.
     *
     * @param array $data
     * @return string
     */
    public function create($data)
    {
        // $data['invoiceNumber'] = $this->getLatestInvoiceNumber();
        return $this->GenericInsertMethod($this->table, $data);
    }

    /**
     * Update a sale.
     *
     * @param int $id
     * @param array $data
     * @return bool
     */
    // public function update($id, $data)
    // {
    //     $query = "
    //         UPDATE $this->table SET 
    //             delivery_date = ?, 
    //             description = ?, 
    //             gate_pass = ?,
    //             credit = ?, 
    //             balance = ?, 
    //             orderStatus = ?, 
    //             paymentStatus = ?, 
    //             purchase_order = ?, 
    //             order_date = ?, 
    //             updated_by = ? 
    //         WHERE orderId = ?
    //     ";
    //     $params = [
    //         $data['delivery_date'],
    //         $data['description'],
    //         $data['gate_pass'],
    //         $data['credit'],
    //         $data['balance'],
    //         $data['orderStatus'],
    //         $data['paymentStatus'],
    //         $data['purchase_order'],
    //         $data['order_date'],
    //         $data['updated_by'],
    //         $id,
    //     ];
    //     $this->executeQuery($query, $params);
    //     return true;
    // }

    public function update($id, $data)
    {
        $where = "orderId = :orderId";
        $params = ['orderId' => $id];

        $this->GenericUpdateMthod($this->table, $data, $where, $params);

        return true;
    }

    /**
     * Delete a sale.
     *
     * @param int $id
     * @return bool
     */
    public function delete($id)
    {
        $this->executeQuery("DELETE FROM $this->table WHERE orderId = ?", [$id]);
        return true;
    }

    /**
     * Create a new order item.
     *
     * @param array $data
     * @return string
     */
    public function createOrderItem($data)
    {
        return $this->GenericInsertMethod('orderitems', $data);
    }

    /**
     * Get all order items.
     *
     * @return array
     */
    public function getAllOrderItems()
    {
        return $this->GenericFetchAll("SELECT * FROM orderitems");
    }

    /**
     * Get an order item by ID.
     *
     * @param int $id
     * @return array|null
     */
    public function getOrderItemById($id)
    {
        return $this->GenericFetchOne("SELECT * FROM orderitems WHERE orderItemId = ?", [$id]);
    }

    /**
     * Update an order item.
     *
     * @param int $id
     * @param array $data
     * @return bool
     */
    public function updateOrderItem($id, $data)
    {
        $query = "
            UPDATE orderitems SET 
                orderId = ?, 
                productId = ?, 
                customer_id = ?, 
                sale_price = ?, 
                quantity = ?,
                updated_by = ? 
            WHERE orderItemId = ?
        ";
        $params = [
            $data['orderId'],
            $data['productId'],
            $data['customer_id'],
            $data['sale_price'],
            $data['quantity'],
            $data['updated_by'],
            $id,
        ];
        $this->executeQuery($query, $params);
        return true;
    }

    /**
     * Delete an order item.
     *
     * @param int $id
     * @return bool
     */
    public function deleteOrderItem($id)
    {
        $this->executeQuery("DELETE FROM orderitems WHERE orderItemId = ?", [$id]);
        return true;
    }
    public function getOrderItemsByOrder($orderId)
    {
        return $this->GenericFetchAll("SELECT * FROM orderitems WHERE orderId = :orderId ORDER BY orderId  DESC", [':orderId' => $orderId]);
    }

    /**
     * Create a new quotation.
     *
     * @param array $data
     * @return string
     */
    public function createQuotation($data)
    {
        return $this->GenericInsertMethod('quotations', $data);
    }

    /**
     * Get all quotations.
     *
     * @return array
     */
    public function getAllQuotations()
    {
        return $this->GenericFetchAll("SELECT * FROM quotations");
    }

    /**
     * Get a quotation by ID.
     *
     * @param int $id
     * @return array|null
     */
    public function getQuotationById($id)
    {
        return $this->GenericFetchOne("SELECT * FROM quotations WHERE quotationId = ?", [$id]);
    }

    /**
     * Update a quotation.
     *
     * @param int $id
     * @param array $data
     * @return bool
     */
    public function updateQuotation($id, $data)
    {
        $query = "
            UPDATE quotations SET 
                orderId = ?, 
                quotationNumber = ?, 
                quotationDate = ?, 
                description = ?, 
                totalAmount = ?, 
                status = ?, 
                updated_by = ? 
            WHERE quotationId = ?
        ";
        $params = [
            $data['orderId'],
            $data['quotationNumber'],
            $data['quotationDate'],
            $data['description'],
            $data['totalAmount'],
            $data['status'],
            $data['updated_by'],
            $id,
        ];
        $this->executeQuery($query, $params);
        return true;
    }

    /**
     * Delete a quotation.
     *
     * @param int $id
     * @return bool
     */
    public function deleteQuotation($id)
    {
        $this->executeQuery("DELETE FROM quotations WHERE quotationId = ?", [$id]);
        return true;
    }
}