<?php

class AuditLog extends BaseModel
{
    protected $table = 'audit_logs'; // Name of the audit logs table

    protected $inventory_log_table = 'inventory_logs'; // Name of the inventory logs table

    /**
     * Log an action to the audit_logs table.
     *
     * @param string $tableName Name of the table being audited.
     * @param int $rowId ID of the row being modified.
     * @param string $action Action performed (create, update, delete).
     * @param array|null $prevData Previous data (before update/delete).
     * @param array|null $newData New data (after create/update).
     * @param int $createdBy User ID who performed the action.
     * @return bool True on success, false on failure.
     */
    public function log($tableName, $rowId, $action, $createdBy, $prevData = null, $newData = null)
    {
        $data = [
            'table_name' => $tableName,
            'row_id' => $rowId,
            'action' => $action,
            'created_by' => $createdBy,
            'prev_data' => $prevData ? json_encode($prevData) : null,
            'new_data' => $newData ? json_encode($newData) : null,
        ];

        // Use the GenericInsertMethod from BaseModel to insert the log
        $this->GenericInsertMethod($this->table, $data);
        return true;
    }

    /**
     * Get all audit logs.
     *
     * @return array Array of audit logs.
     */
    public function getAllLogs()
    {
        return $this->GenericFetchAll("SELECT * FROM $this->table ORDER BY id DESC");
    }

    /**
     * Get audit logs by table name.
     *
     * @param string $tableName Name of the table.
     * @return array Array of audit logs for the specified table.
     */
    public function getLogsByTable($tableName)
    {
        return $this->GenericFetchAll("SELECT * FROM $this->table WHERE table_name = :table_name ORDER BY id DESC", [':table_name' => $tableName]);
    }

    /**
     * Get audit logs by user ID.
     *
     * @param int $userId ID of the user.
     * @return array Array of audit logs for the specified user.
     */
    public function getLogsByUser($userId)
    {
        return $this->GenericFetchAll("SELECT * FROM $this->table WHERE created_by = :created_by ORDER BY id DESC", [':created_by' => $userId]);
    }

    /**
     * Get audit logs by action.
     *
     * @param string $action Action performed (create, update, delete).
     * @return array Array of audit logs for the specified action.
     */
    public function getLogsByAction($action)
    {
        return $this->GenericFetchAll("SELECT * FROM $this->table WHERE action = :action ORDER BY id DESC", [':action' => $action]);
    }

    /**
     * Get audit logs by date range.
     *
     * @param string $startDate Start date (YYYY-MM-DD).
     * @param string $endDate End date (YYYY-MM-DD).
     * @return array Array of audit logs within the specified date range.
     */
    public function getLogsByDateRange($startDate, $endDate)
    {
        return $this->GenericFetchAll("
            SELECT * FROM $this->table 
            WHERE created_at BETWEEN :start_date AND :end_date 
            ORDER BY created_at DESC
        ", [':start_date' => $startDate, ':end_date' => $endDate]);
    }

    /**
     * Get audit logs by row ID.
     *
     * @param int $rowId ID of the row.
     * @return array Array of audit logs for the specified row.
     */
    public function getLogsByRowId($rowId)
    {
        return $this->GenericFetchAll("SELECT * FROM $this->table WHERE row_id = :row_id ORDER BY id DESC", [':row_id' => $rowId]);
    }

    /**
     * Get paginated logs.
     *
     * @param int $limit
     * @param int $offset
     * @return array
     */
    public function getPaginatedLogs($limit, $offset)
    {
        // Ensure values are integers to prevent SQL injection
        $limit = (int)$limit;
        $offset = (int)$offset;

        // Concatenate directly into the query
        return $this->GenericFetchAll(
            "SELECT * FROM $this->table ORDER BY id DESC LIMIT $limit OFFSET $offset"
        );
    }

    /**
     * Get total log count.
     *
     * @return int
     */
    public function getTotalLogCount()
    {
        $result = $this->GenericFetchOne("SELECT COUNT(*) as count FROM $this->table");
        return $result['count'];
    }

    /**
     * Delete all audit logs.
     *
     * @return bool
     */
    public function deleteAllAuditLogs()
    {
        $this->executeQuery("DELETE FROM $this->table");
        return true;
    }

    // Inventory Logs
    public function createInventorylog($rowId, $action, $message, $description, $createdBy, $qty)
    {
        $data = [
            'row_id' => $rowId,
            'action' => $action,
            'message' => $message,
            'description' => $description,
            'created_by' => $createdBy,
            'qty' => $qty,

        ];
        // Use the GenericInsertMethod from BaseModel to insert the log
        $this->GenericInsertMethod("inventory_logs", $data);
        return true;
    }
    // ORDER BY id DESC
    public function getAllInventoryLogs()
    {
        return $this->GenericFetchAll("SELECT * FROM inventory_logs ORDER BY id DESC");
    }

    /**
     * Get audit logs by table name.
     *
     * @param string $tableName Name of the table.
     * @return array Array of audit logs for the specified table.
     */
    public function getInventoryLogsByProductId($product_id, $limit, $offset)
    {
        return $this->GenericFetchAll("SELECT * FROM `inventory_logs` WHERE row_id = :row_id ORDER BY created_at DESC LIMIT $limit OFFSET $offset", [':row_id' => $product_id]);
    }

    /**
     * Get paginated inventory logs.
     *
     * @param int $limit
     * @param int $offset
     * @return array
     */
    public function getPaginatedInventoryLogs($product_id, $limit, $offset)
    {
        // Ensure values are integers to prevent SQL injection
        $limit = (int)$limit;
        $offset = (int)$offset;

        // Concatenate directly into the query
        return $this->GenericFetchAll(
            "SELECT * FROM inventory_logs ORDER BY id DESC LIMIT $limit OFFSET $offset"
        );
    }

    /**
     * Get total inventory log count.
     *
     * @return int
     */
    public function getTotalInventoryLogCount($product_id)
    {
        $result = $this->GenericFetchOne("SELECT COUNT(*) as count FROM $this->inventory_log_table WHERE row_id = :row_id", [':row_id' => $product_id]);
        return $result['count'];
    }

    /**
     * Delete inventory logs by row ID.
     *
     * @param int $rowId
     * @return bool
     */
    public function deleteInventoryLogsByRowId($rowId)
    {
        $query = "DELETE FROM $this->inventory_log_table WHERE row_id = :id";
        $this->executeQuery($query, [':id' => $rowId]);
        return true;
    }
}
