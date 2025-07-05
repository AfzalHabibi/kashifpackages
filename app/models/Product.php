<?php

class Product extends BaseModel
{
    protected $table = 'products'; // Name of the products table

    
    public function getAll($page = 1)
    {
        $limit = PAGINATION_LIMIT; // Use PAGINATION_LIMIT constant
        $offset = ($page - 1) * $limit;
        return $this->GenericFetchAll("SELECT * FROM $this->table LIMIT $offset, $limit");
    }

    public function getById($id)
    {
        return $this->GenericFetchOne("SELECT * FROM $this->table WHERE product_id = :id", [':id' => $id]);
    }
    public function getByName($name)
    {
        return $this->GenericFetchOne("SELECT * FROM $this->table WHERE product_name = :name", [':name' => $name]);
    }
    public function getFiltered($filters, $limit, $offset)
{
    $where = [];
    $params = [];

    if (!empty($filters['product_name'])) {
        $where[] = "product_name LIKE :product_name";
        $params[':product_name'] = '%' . $filters['product_name'] . '%';
    }
    if (!empty($filters['sale_price'])) {
        $where[] = "sale_price = :sale_price";
        $params[':sale_price'] = $filters['sale_price'];
    }
    if (!empty($filters['purchase_price'])) {
        $where[] = "purchase_price = :purchase_price";
        $params[':purchase_price'] = $filters['purchase_price'];
    }
    if (!empty($filters['quantity'])) {
        $where[] = "quantity = :quantity";
        $params[':quantity'] = $filters['quantity'];
    }

    $whereSql = $where ? 'WHERE ' . implode(' AND ', $where) : '';
    $sql = "SELECT * FROM $this->table $whereSql LIMIT $limit OFFSET $offset";
    return $this->GenericFetchAll($sql, $params);
}

public function getFilteredCount($filters)
{
    $where = [];
    $params = [];

    if (!empty($filters['product_name'])) {
        $where[] = "product_name LIKE :product_name";
        $params[':product_name'] = '%' . $filters['product_name'] . '%';
    }
    if (!empty($filters['sale_price'])) {
        $where[] = "sale_price = :sale_price";
        $params[':sale_price'] = $filters['sale_price'];
    }
    if (!empty($filters['purchase_price'])) {
        $where[] = "purchase_price = :purchase_price";
        $params[':purchase_price'] = $filters['purchase_price'];
    }
    if (!empty($filters['quantity'])) {
        $where[] = "quantity = :quantity";
        $params[':quantity'] = $filters['quantity'];
    }

    $whereSql = $where ? 'WHERE ' . implode(' AND ', $where) : '';
    $sql = "SELECT COUNT(*) as count FROM $this->table $whereSql";
    $result = $this->GenericFetchOne($sql, $params);
    return $result['count'];
}
    public function getBySaleAble()
    {
        return $this->GenericFetchAll("SELECT * FROM $this->table WHERE sale_able = :sale_able", [':sale_able' => 1]);
    }
    public function getByOnlySaleAble()
    {
        return $this->GenericFetchAll("SELECT * FROM $this->table WHERE sale_able = :sale_able AND purchase_able = :purchase_able", [':sale_able' => 1, ':purchase_able' => 0]);
    }
    
    public function create($data)
    {

        return $this->GenericInsertMethod($this->table, $data);
    }

    public function update($id, $data)
    {
        $where = "product_id = :product_id";
        $params = ['product_id' => $id];

        $this->GenericUpdateMthod($this->table, $data, $where, $params);

        return true;
    }
    public function delete($id)
    {
        $query = "DELETE FROM $this->table WHERE product_id = :id";
        $this->executeQuery($query, [':id' => $id]);
        return true;
    }

    public function getPaginated($limit, $offset)
    {
        // Ensure values are integers to prevent SQL injection
        $limit = (int)$limit;
        $offset = (int)$offset;

        // Concatenate directly into the query
        return $this->GenericFetchAll(
            "SELECT * FROM products LIMIT $limit OFFSET $offset"
        );
    }


    public function getTotalCount()
    {
        $result = $this->GenericFetchOne("SELECT COUNT(*) as count FROM products");
        return $result['count'];
    }


    
    // production methods
    public function getAllProduction_plans()
    {
        return $this->GenericFetchAll("SELECT * FROM production_plans");
    }
    public function getProduction_planById($id)
    {
        return $this->GenericFetchOne("SELECT * FROM production_plans WHERE production_plan_id = :id", [':id' => $id]);
    }
    public function getAllProduction_plan_items($id)
    {
        return $this->GenericFetchAll("SELECT * FROM production_plan_items WHERE production_plan_id = :production_plan_id", [':production_plan_id' => $id]);
    }
    public function getAllproduction_plan_execuations()
    {
        return $this->GenericFetchAll("SELECT * FROM production_plan_execuations ");
    }
    /**
     * Get purchaseable products.
     *
     * @return array
     */
    public function getByPurchaseAble()
    {
        return $this->GenericFetchAll("SELECT * FROM $this->table WHERE purchase_able = :purchase_able", [':purchase_able' => 1]);
    }

    public function createProduction_plans($data)
    {
        return $this->GenericInsertMethod("production_plans", $data);
    }
    public function createProduction_plan_items($data)
    {
        return $this->GenericInsertMethod("production_plan_items", $data);
    }
    // createProduction_executions
    public function createProduction_executions($data)
    {
        return $this->GenericInsertMethod("production_plan_execuations", $data);
    }
    public function updateProductionPlan($id, $data)
    {
        $where = "production_plan_id = :production_plan_id";
        $params = ['production_plan_id' => $id];

        $this->GenericUpdateMthod("production_plans", $data, $where, $params);

        return true;
    }
    public function updateProductionItems($id, $data)
    {
        $where = "production_plan_item_id = :production_plan_item_id";
        $params = ['production_plan_item_id' => $id];

        $this->GenericUpdateMthod("production_plan_items", $data, $where, $params);

        return true;
    }
    public function deleteProductionItems($id)
    {
        $query = "DELETE FROM production_plan_items WHERE production_plan_item_id = :id";
        $this->executeQuery($query, [':id' => $id]);
        return true;
    }
    public function deleteProductionPlan($id)
    {
        $query = "DELETE FROM production_plans WHERE production_plan_id = :id";
        $this->executeQuery($query, [':id' => $id]);
        return true;
    }
    public function updateByOrderPlaced($id, $data)
    {
        $query = "UPDATE $this->table SET quantity = :quantity WHERE product_id = :id";
        $params = [
            ':quantity' => $data['quantity'],
            ':id' => $id,
        ];

        $this->executeQuery($query, $params);
        return true;
    }

    public function updateByPurchase($id, $data)
    {
        $query = "UPDATE $this->table SET quantity = :quantity WHERE product_id = :id";
        $data[':id'] = $id;
        $this->executeQuery($query, $data);
        return true;
    }

    

    public function hasOrderReferences($product_id)
    {
        $sql = "SELECT COUNT(*) as count FROM sale_items WHERE product_id = ?";
        $result = $this->GenericFetchOne($sql, [$product_id]);
        return $result['count'] > 0;
    }

    public function hasPurchaseReferences($product_id)
    {
        $sql = "SELECT COUNT(*) as count FROM purchase_items WHERE product_id = ?";
        $result = $this->GenericFetchOne($sql, [$product_id]);
        return $result['count'] > 0;
    }

    public function hasChallanReferences($product_id)
    {
        $sql = "SELECT COUNT(*) as count FROM delivery_challan_items WHERE product_id = ?";
        $result = $this->GenericFetchOne($sql, [$product_id]);
        return $result['count'] > 0;
    }
}
