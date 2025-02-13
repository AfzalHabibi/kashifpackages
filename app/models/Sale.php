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
        return $this->GenericFetchAll("SELECT * FROM $this->table order by order_id desc");
    }

    /**
     * Search sales with pagination.
     *
     * @param array $params
     * @param int $limit
     * @param int $offset
     * @return array
     */
    public function searchSales($params, $limit, $offset)
    {
        // Ensure at least one parameter is provided
        if (empty($params['order_date']) && empty($params['customer_id']) && empty($params['order_status'])) {
            return []; // Return empty result if all fields are missing
        }

        // Base query
        $query = "SELECT * FROM $this->table WHERE 1=1";
        $queryParams = [];

        // Append conditions dynamically using LIKE
        if (!empty($params['order_date'])) {
            $query .= " AND order_date LIKE :order_date";
            $queryParams[':order_date'] = "%" . $params['order_date'] . "%";
        }

        if (!empty($params['customer_id'])) {
            $query .= " AND customer_id LIKE :customer_id";
            $queryParams[':customer_id'] = "%" . $params['customer_id'] . "%";
        }

        if (!empty($params['order_status'])) {
            $query .= " AND order_status LIKE :order_status";
            $queryParams[':order_status'] = "%" . $params['order_status'] . "%";
        }

        // Add pagination
        $query .= " LIMIT $limit OFFSET $offset";

        // Execute the query
        return $this->GenericFetchAll($query, $queryParams);
    }

    /**
     * Get total count of search results.
     *
     * @param array $params
     * @return int
     */
    public function getTotalSearchCount($params)
    {
        // Ensure at least one parameter is provided
        if (empty($params['order_date']) && empty($params['customer_id']) && empty($params['order_status'])) {
            return 0; // Return 0 if all fields are missing
        }

        // Base query
        $query = "SELECT COUNT(*) as count FROM $this->table WHERE 1=1";
        $queryParams = [];

        // Append conditions dynamically using LIKE
        if (!empty($params['order_date'])) {
            $query .= " AND order_date LIKE :order_date";
            $queryParams[':order_date'] = "%" . $params['order_date'] . "%";
        }

        if (!empty($params['customer_id'])) {
            $query .= " AND customer_id LIKE :customer_id";
            $queryParams[':customer_id'] = "%" . $params['customer_id'] . "%";
        }

        if (!empty($params['order_status'])) {
            $query .= " AND order_status LIKE :order_status";
            $queryParams[':order_status'] = "%" . $params['order_status'] . "%";
        }

        // Execute the query
        $result = $this->GenericFetchOne($query, $queryParams);
        return $result['count'];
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
        $result = $this->GenericFetchOne("SELECT MAX(invoice_number) as maxInvoice FROM $this->table");

        // Return the next invoice number
        return $result['maxInvoice'] ? $result['maxInvoice'] + 1 : $defaultInvoiceNumber;
    }
    /**
     * Update the invoice number in the orders table.
     *
     * @param int $invoice_number
     * @return bool
     */
    public function updateInvoiceNumber($invoice_number)
    {
        $query = "UPDATE $this->table SET invoice_number = ? WHERE order_id = 1";
        $this->executeQuery($query, [$invoice_number]);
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
        return $this->GenericFetchOne("SELECT * FROM $this->table WHERE order_id = ?", [$id]);
    }
    public function getOrdersByDateMonthWise($month=null)
    {
        if ($month === null) {
            $month = date('n'); // 'n' returns the current month without leading zeros (1-12)
        }
    
        return $this->GenericFetchAll("SELECT * FROM $this->table WHERE MONTH(order_date)= ?", [$month]);
    }
    
    /**
     * Create a new sale.
     *
     * @param array $data
     * @return string
     */
    public function create($data)
    {
        return $this->GenericInsertMethod($this->table, $data);
    }

    public function update($id, $data)
    {
        $where = "order_id = :order_id";
        $params = ['order_id' => $id];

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
        $this->executeQuery("DELETE FROM $this->table WHERE order_id = ?", [$id]);
        return true;
    }

    public function getOrdersByCustomerId($customer_id)
    {
        return $this->GenericFetchAll("SELECT * FROM orders WHERE customer_id = :customer_id ORDER BY customer_id  DESC", [':customer_id' => $customer_id]);
    }
    /**
     * Create a new order item.
     *
     * @param array $data
     * @return string
     */
    public function createOrderItem($data)
    {
        return $this->GenericInsertMethod('order_items', $data);
    }

    /**
     * Get all order items.
     *
     * @return array
     */
    public function getAllOrderItems()
    {
        return $this->GenericFetchAll("SELECT * FROM order_items");
    }

    /**
     * Get an order item by ID.
     *
     * @param int $id
     * @return array|null
     */
    public function getOrderItemById($id)
    {
        return $this->GenericFetchOne("SELECT * FROM order_items WHERE order_item_id = ?", [$id]);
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
            UPDATE order_items SET 
                order_id = ?, 
                product_id = ?, 
                customer_id = ?, 
                sale_price = ?, 
                quantity = ?,
                updated_by = ? 
            WHERE order_item_id = ?
        ";
        $params = [
            $data['order_id'],
            $data['product_id'],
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
        $this->executeQuery("DELETE FROM order_items WHERE order_item_id = ?", [$id]);
        return true;
    }
    public function getOrderItemsByOrder($order_id)
    {
        return $this->GenericFetchAll("SELECT * FROM order_items WHERE order_id = :order_id ORDER BY order_id  DESC", [':order_id' => $order_id]);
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
        return $this->GenericFetchOne("SELECT * FROM quotations WHERE quotation_id = ?", [$id]);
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
        $where = "quotation_id  = :quotation_id";
        $params = ['quotation_id' => $id];
        
        $this->GenericUpdateMthod("quotations", $data, $where, $params);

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
        $this->executeQuery("DELETE FROM quotations WHERE quotation_id = ?", [$id]);
        return true;
    }



    /**
     * Create a new order item.
     *
     * @param array $data
     * @return string
     */
    public function createQuotationItem($data)
    {
        return $this->GenericInsertMethod(' quotation_items', $data);
    }

    /**
     * Get all order items.
     *
     * @return array
     */
    public function getAllQuotationItems()
    {
        return $this->GenericFetchAll("SELECT * FROM  quotation_items");
    }

    /**
     * Get an order item by ID.
     *
     * @param int $id
     * @return array|null
     */
    public function getQuotationItemById($id)
    {
        return $this->GenericFetchOne("SELECT * FROM  quotation_items WHERE quotation_item_id = ?", [$id]);
    }

    /**
     * Update an order item.
     *
     * @param int $id
     * @param array $data
     * @return bool
     */
    public function updateQuotationItem($id, $data)
    {
        $where = "quotation_item_id = :quotation_item_id";
        $params = ['quotation_item_id' => $id];

        $this->GenericUpdateMthod("quotation_items", $data, $where, $params);

        return true;
    }

    public function getQuotationItemsByQuotationId($quotation_id )
    {
        return $this->GenericFetchAll("SELECT * FROM quotation_items WHERE quotation_id = :quotation_id ORDER BY quotation_id  DESC", [':quotation_id' => $quotation_id]);
    }
    /**
     * Delete an order item.
     *
     * @param int $id
     * @return bool
     */
    public function deleteQuotationItem($id)
    {
        $this->executeQuery("DELETE FROM  quotation_items WHERE quotation_item_id = ?", [$id]);
        return true;
    }
    public function getQuotationItemsByQoutId($quotation_item_id)
    {
        return $this->GenericFetchAll("SELECT * FROM  quotation_items WHERE quotation_item_id = :quotation_item_id ORDER BY quotation_item_id  DESC", [':quotation_item_id' => $quotation_item_id]);
    }

    /**
     * Get paginated quotations.
     *
     * @param int $limit
     * @param int $offset
     * @return array
     */
    public function getPaginatedQuotations($limit, $offset)
    {
        // Ensure values are integers to prevent SQL injection
        $limit = (int)$limit;
        $offset = (int)$offset;

        // Concatenate directly into the query
        return $this->GenericFetchAll(
            "SELECT * FROM quotations ORDER BY quotation_id DESC LIMIT $limit OFFSET $offset"
        );
    }

    /**
     * Get total quotation count.
     *
     * @return int
     */
    public function getTotalQuotationCount()
    {
        $result = $this->GenericFetchOne("SELECT COUNT(*) as count FROM quotations");
        return $result['count'];
    }

    public function getDeliveryChallansByOrderId($order_id)
    {
        $challans = $this->GenericFetchAll(
            "SELECT * FROM delivery_challans WHERE order_id = :order_id ORDER BY challan_date DESC",
            [':order_id' => $order_id]
        );

        foreach ($challans as &$challan) {
            $challan['items'] = $this->getDeliveryChallanItems($challan['delivery_challan_id']);
        }

        return $challans;
    }

    public function createDeliveryChallan($data)
    {
        return $this->GenericInsertMethod('delivery_challans', $data);
    }
    public function updateDeliveryChallan($challan_id,$data)
    {
        $where = "delivery_challan_id = :delivery_challan_id";
        $params = [
            'delivery_status' => $data['challan_date'],
            'delivery_status' =>  $data['delivery_status']
        ];
        
        $this->GenericUpdateMthod("delivery_challans", $data, $where, $params);

        return true;
    }

    public function createDeliveryChallanItem($data)
    {
        return $this->GenericInsertMethod('delivery_challan_items', $data);
    }

    public function getDeliveryChallanItems($challanId)
    {
        return $this->GenericFetchAll(
            "SELECT * FROM delivery_challan_items WHERE challan_id = :challan_id",
            [':challan_id' => $challanId]
        );
    }

    /**
     * Get paginated sales.
     *
     * @param int $limit
     * @param int $offset
     * @return array
     */
    public function getPaginatedSales($limit, $offset)
    {
        // Ensure values are integers to prevent SQL injection
        $limit = (int)$limit;
        $offset = (int)$offset;

        // Concatenate directly into the query
        return $this->GenericFetchAll(
            "SELECT * FROM orders ORDER BY order_id DESC LIMIT $limit OFFSET $offset"
        );
    }

    /**
     * Get total sales count.
     *
     * @return int
     */
    public function getTotalSalesCount()
    {
        $result = $this->GenericFetchOne("SELECT COUNT(*) as count FROM orders");
        return $result['count'];
    }

    public function getDeliveredQtyByOrderItemId($order_item_id)
    {
        $result = $this->GenericFetchOne(
            "SELECT SUM(quantity_delivered) as deliveredQty FROM delivery_challan_items WHERE order_item_id = :order_item_id",
            [':order_item_id' => $order_item_id]
        );
        return $result['deliveredQty'] ?? 0;
    }

    public function getTodaySalesStats() {
        $today = date('Y-m-d');
        return $this->GenericFetchOne(
            "SELECT COUNT(*) as count, 
                    SUM(gross_amount) as total_amount 
             FROM $this->table 
             WHERE DATE(order_date) = ?", 
            [$today]
        );
    }

    public function getMonthSalesStats() {
        $firstDay = date('Y-m-01');
        $lastDay = date('Y-m-t');
        return $this->GenericFetchOne(
            "SELECT COUNT(*) as count, 
                    SUM(gross_amount) as total_amount 
             FROM $this->table 
             WHERE order_date BETWEEN ? AND ?",
            [$firstDay, $lastDay]
        );
    }

    public function getMonthlyAverageSales()
    {
        $firstDay = date('Y-m-01');
        $lastDay = date('Y-m-t');
        return $this->GenericFetchOne(
            "SELECT AVG(gross_amount) as average_amount 
             FROM $this->table 
             WHERE order_date BETWEEN ? AND ?",
            [$firstDay, $lastDay]
        );
    }

    public function getLastSevenDaysSales()
    {
        $query = "SELECT 
            DATE(order_date) as date,
            COUNT(*) as count,
            SUM(gross_amount) as total_amount
            FROM orders 
            WHERE order_date >= DATE_SUB(CURDATE(), INTERVAL 6 DAY)
            GROUP BY DATE(order_date)
            ORDER BY date ASC";
        
        return $this->GenericFetchAll($query);
    }
}