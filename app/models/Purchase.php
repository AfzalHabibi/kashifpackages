<?php

class Purchase extends BaseModel
{
    protected $table = 'purchase'; // Name of the purchase table

    /**
     * Get all purchases.
     *
     * @return array
     */
    public function getAll()
    {
        return $this->GenericFetchAll("SELECT * FROM $this->table");
    }

    /**
     * Get a purchase by ID.
     *
     * @param int $id
     * @return array|null
     */
    public function getById($id)
    {
        return $this->GenericFetchOne("SELECT * FROM $this->table WHERE purchase_id = :id", [':id' => $id]);
    }

    /**
     * Create a new purchase.
     *
     * @param array $data
     * @return string
     */
    public function create($data)
    {
        return $this->GenericInsertMethod($this->table, $data);
    }

    /**
     * Update a purchase.
     *
     * @param int $id
     * @param array $data
     * @return bool
     */
    public function update($id, $data)
    {
        $where = "purchase_id = :purchase_id";
        $params = ['purchase_id' => $id];

        $this->GenericUpdateMthod($this->table, $data, $where, $params);

        return true;
    }

    /**
     * Delete a purchase.
     *
     * @param int $id
     * @return bool
     */
    public function delete($id)
    {
        $query = "DELETE FROM $this->table WHERE purchase_id = :id";
        $this->executeQuery($query, [':id' => $id]);
        return true;
    }

    /**
     * Create a new purchase item.
     *
     * @param array $data
     * @return string
     */
    public function createPurchaseItem($data)
    {
        return $this->GenericInsertMethod('purchase_items', $data);
    }

    /**
     * Get all purchase items.
     *
     * @return array
     */
    public function getAllpurchase_items()
    {
        return $this->GenericFetchAll("SELECT * FROM purchase_items");
    }

    /**
     * Get a purchase item by ID.
     *
     * @param int $id
     * @return array|null
     */
    public function getPurchaseItemById($id)
    {
        return $this->GenericFetchOne("SELECT * FROM purchase_items WHERE id = :id", [':id' => $id]);
    }
    public function getPurchaseItemByPurchaseId($id)
    {
        return $this->GenericFetchAll("SELECT * FROM purchase_items WHERE purchaseId = :purchaseId", [':purchaseId' => $id]);
    }

    /**
     * Update a purchase item.
     *
     * @param int $id
     * @param array $data
     * @return bool
     */
    public function updatePurchaseItem($id, $data)
    {
        $query = "
            UPDATE purchase_items SET 
                purchaseId = :purchaseId, 
                product_id = :product_id, 
                customer_id = :customer_id, 
                sale_price = :sale_price, 
                quantity = :quantity,
                updated_by = :updated_by 
            WHERE id = :id
        ";
        $data[':id'] = $id;
        $this->executeQuery($query, $data);
        return true;
    }

    /**
     * Delete a purchase item.
     *
     * @param int $id
     * @return bool
     */
    public function deletePurchaseItem($id)
    {
        $query = "DELETE FROM purchase_items WHERE id = :id";
        $this->executeQuery($query, [':id' => $id]);
        return true;
    }

    /**
     * Get paginated purchases.
     *
     * @param int $limit
     * @param int $offset
     * @return array
     */
    public function getPaginated($limit, $offset)
    {
        // Ensure values are integers to prevent SQL injection
        $limit = (int)$limit;
        $offset = (int)$offset;

        // Concatenate directly into the query
        return $this->GenericFetchAll(
            "SELECT * FROM $this->table ORDER BY purchase_id DESC LIMIT $limit OFFSET $offset"
        );
    }

    /**
     * Get total purchase count.
     *
     * @return int
     */
    public function getTotalCount()
    {
        $result = $this->GenericFetchOne("SELECT COUNT(*) as count FROM $this->table");
        return $result['count'];
    }

    /**
     * Get today's purchase statistics.
     *
     * @return array
     */
    public function getTodayPurchaseStats()
    {
        $today = date('Y-m-d');
        return $this->GenericFetchOne(
            "SELECT COUNT(*) as count, 
                    SUM(gross_amount) as total_amount 
             FROM $this->table 
             WHERE DATE(purchase_date) = ?", 
            [$today]
        );
    }

    /**
     * Get this month's purchase statistics.
     *
     * @return array
     */
    public function getMonthPurchaseStats()
    {
        $firstDay = date('Y-m-01');
        $lastDay = date('Y-m-t');
        return $this->GenericFetchOne(
            "SELECT COUNT(*) as count, 
                    SUM(gross_amount) as total_amount 
             FROM $this->table 
             WHERE purchase_date BETWEEN ? AND ?",
            [$firstDay, $lastDay]
        );
    }

    /**
     * Get monthly average purchases.
     *
     * @return array
     */
    public function getMonthlyAveragePurchases()
    {
        $firstDay = date('Y-m-01');
        $lastDay = date('Y-m-t');
        return $this->GenericFetchOne(
            "SELECT AVG(gross_amount) as average_amount 
             FROM $this->table 
             WHERE purchase_date BETWEEN ? AND ?",
            [$firstDay, $lastDay]
        );
    }

    /**
     * Get last 7 days purchases.
     *
     * @return array
     */
    public function getLastSevenDaysPurchases()
    {
        $query = "SELECT 
            DATE(purchase_date) as date,
            COUNT(*) as count,
            SUM(gross_amount) as total_amount
            FROM purchase 
            WHERE purchase_date >= DATE_SUB(CURDATE(), INTERVAL 6 DAY)
            GROUP BY DATE(purchase_date)
            ORDER BY date ASC";
        
        return $this->GenericFetchAll($query);
    }

public function getStatsByRange($start, $end) {
    return $this->GenericFetchOne(
        "SELECT COUNT(*) as count, SUM(gross_amount) as total_amount FROM $this->table WHERE purchase_date BETWEEN ? AND ?",
        [$start, $end]
    );
}
public function getAverageByRange($start, $end) {
    return $this->GenericFetchOne(
        "SELECT AVG(gross_amount) as average_amount FROM $this->table WHERE purchase_date BETWEEN ? AND ?",
        [$start, $end]
    );
}
public function getChartData($filter) {
    if ($filter === 'year') {
        $query = "SELECT DATE_FORMAT(purchase_date, '%b') as date, SUM(gross_amount) as total_amount
                  FROM $this->table
                  WHERE YEAR(purchase_date) = YEAR(CURDATE())
                  GROUP BY MONTH(purchase_date)
                  ORDER BY MONTH(purchase_date)";
    } else {
        $query = "SELECT DATE(purchase_date) as date, SUM(gross_amount) as total_amount
                  FROM $this->table
                  WHERE purchase_date >= DATE_SUB(CURDATE(), INTERVAL 6 DAY)
                  GROUP BY DATE(purchase_date)
                  ORDER BY date ASC";
    }
    return $this->GenericFetchAll($query);
}
}