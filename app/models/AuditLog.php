<?php

class AuditLog extends BaseModel
{
    protected $table = 'audit_logs'; // Name of the audit logs table

    protected $inventory_log_table = 'inventory_logs'; // Name of the inventory logs table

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

    public function getAllLogs()
    {
        return $this->GenericFetchAll("SELECT * FROM $this->table ORDER BY id DESC");
    }

    public function getLogsByTable($tableName)
    {
        return $this->GenericFetchAll("SELECT * FROM $this->table WHERE table_name = :table_name ORDER BY id DESC", [':table_name' => $tableName]);
    }

    public function getLogsByUser($userId)
    {
        return $this->GenericFetchAll("SELECT * FROM $this->table WHERE created_by = :created_by ORDER BY id DESC", [':created_by' => $userId]);
    }

    public function getLogsByAction($action)
    {
        return $this->GenericFetchAll("SELECT * FROM $this->table WHERE action = :action ORDER BY id DESC", [':action' => $action]);
    }

    public function getLogsByDateRange($startDate, $endDate)
    {
        return $this->GenericFetchAll("
            SELECT * FROM $this->table 
            WHERE created_at BETWEEN :start_date AND :end_date 
            ORDER BY created_at DESC
        ", [':start_date' => $startDate, ':end_date' => $endDate]);
    }

    public function getLogsByRowId($rowId)
    {
        return $this->GenericFetchAll("SELECT * FROM $this->table WHERE row_id = :row_id ORDER BY id DESC", [':row_id' => $rowId]);
    }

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

    
    public function getTotalLogCount()
    {
        $result = $this->GenericFetchOne("SELECT COUNT(*) as count FROM $this->table");
        return $result['count'];
    }

    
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

    public function getInventoryLogsByProductId($product_id, $limit, $offset)
    {
        return $this->GenericFetchAll("SELECT * FROM `inventory_logs` WHERE row_id = :row_id ORDER BY created_at DESC LIMIT $limit OFFSET $offset", [':row_id' => $product_id]);
    }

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

    public function getTotalInventoryLogCount($product_id)
    {
        $result = $this->GenericFetchOne("SELECT COUNT(*) as count FROM $this->inventory_log_table WHERE row_id = :row_id", [':row_id' => $product_id]);
        return $result['count'];
    }

    public function deleteInventoryLogsByRowId($rowId)
    {
        $query = "DELETE FROM $this->inventory_log_table WHERE row_id = :id";
        $this->executeQuery($query, [':id' => $rowId]);
        return true;
    }
}
