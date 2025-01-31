<?php
require_once __DIR__ . '/Database.php';

class BaseModel
{
    protected $conn;

    public function __construct()
    {
        $db = new Database();
        $this->conn = $db->connect();
    }

    /**
     * Execute a query with parameters.
     *
     * @param string $query
     * @param array $params
     * @return PDOStatement
     * @throws Exception
     */
    protected function executeQuery($query, $params = [])
    {
       
        try {
            $stmt = $this->conn->prepare($query);
            $stmt->execute($params);
            return $stmt;
        } catch (PDOException $e) {
            // Log the error
            error_log("Database Error: " . $e->getMessage());
            $_SESSION["errors"]=$e->getMessage();
            // Throw a custom exception with a user-friendly message
            throw new Exception("A database error occurred. Please try again later.");
        }
    }

    /**
     * Fetch all rows from a query.
     *
     * @param string $query
     * @param array $params
     * @return array
     */
    protected function GenericFetchAll($query, $params = [])
    {
        $stmt = $this->executeQuery($query, $params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Fetch a single row from a query.
     *
     * @param string $query
     * @param array $params
     * @return array|null
     */
    protected function GenericFetchOne($query, $params = [])
    {
        $stmt = $this->executeQuery($query, $params);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    /**
     * Insert data into a table.
     *
     * @param string $table
     * @param array $data
     * @return string
     */
    protected function GenericInsertMethod($table, $data)
    {
        $columns = implode(', ', array_keys($data));
        
        $values = ':' . implode(', :', array_keys($data));
        
        $query = "INSERT INTO {$table} ({$columns}) VALUES ({$values})";
        $this->executeQuery($query, $data);
        
        return $this->conn->lastInsertId();
    }

    /**
     * Update data in a table.
     *
     * @param string $table
     * @param array $data
     * @param string $where
     * @param array $params
     */
    public function GenericUpdateMthod($table, $data, $where, $params = [])
    {
        $set = implode(', ', array_map(function($key) {
            return "{$key} = :{$key}";
        }, array_keys($data)));
        $query = "UPDATE {$table} SET {$set} WHERE {$where}";
        $this->executeQuery($query, array_merge($data, $params));
    }

    /**
     * Delete data from a table.
     *
     * @param string $table
     * @param string $where
     * @param array $params
     */
    protected function GenericDeleteMethod($table, $where, $params = [])
    {
        $query = "DELETE FROM {$table} WHERE {$where}";
        $this->executeQuery($query, $params);
    }




    public function GenericGetRowId($tableName)
    {
        // Fetch the next AUTO_INCREMENT value for the 'orders' table
        $stmt = $this->conn->query("SHOW TABLE STATUS LIKE '$tableName'");
        $tableStatus = $stmt->fetch(PDO::FETCH_ASSOC);

        // Return the next AUTO_INCREMENT value
        return $tableStatus['Auto_increment'];
    }
    public function getUserNameById($userId){
        $userData=$this->GenericFetchOne("SELECT * FROM users WHERE user_id = :id", [':id' => $userId]);
        $userName=$userData["userName"];
        return $userName;
    }

}