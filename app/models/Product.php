<?php

class Product extends BaseModel
{
    protected $table = 'products'; // Name of the products table

    /**
     * Get all products.
     *
     * @param int $page
     * @return array
     */
    public function getAll($page = 1)
    {
        $limit = PAGINATION_LIMIT; // Use PAGINATION_LIMIT constant
        $offset = ($page - 1) * $limit;
        return $this->GenericFetchAll("SELECT * FROM $this->table LIMIT $offset, $limit");
    }

    /**
     * Get a product by ID.
     *
     * @param int $id
     * @return array|null
     */
    public function getById($id)
    {
        return $this->GenericFetchOne("SELECT * FROM $this->table WHERE product_id = :id", [':id' => $id]);
    }
    public function getByName($name)
    {
        return $this->GenericFetchOne("SELECT * FROM $this->table WHERE product_name = :name", [':name' => $name]);
    }

    /**
     * Get saleable products.
     *
     * @return array
     */
    public function getBySaleAble()
    {
        return $this->GenericFetchAll("SELECT * FROM $this->table WHERE sale_able = :sale_able", [':sale_able' => 1]);
    }
    public function getByOnlySaleAble()
    {
        return $this->GenericFetchAll("SELECT * FROM $this->table WHERE sale_able = :sale_able AND purchase_able = :purchase_able", [':sale_able' => 1, ':purchase_able' => 0]);
    }
    public function getAllProduct_recipes()
    {
        return $this->GenericFetchAll("SELECT * FROM product_recipes");
    }
    public function getRawProduct_recipes($id)
    {
        return $this->GenericFetchAll("SELECT * FROM product_recipes WHERE product_id = :product_id", [':product_id' => $id]);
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

    /**
     * Create a new product.
     *
     * @param array $data
     * @return string
     */
    public function create($data)
    {

        return $this->GenericInsertMethod($this->table, $data);
    }
    public function createProductRecipie($data)
    {
        return $this->GenericInsertMethod("product_recipes", $data);
    }

    /**
     * Update a product.
     *
     * @param int $id
     * @param array $data
     * @return bool
     */
    public function update($id, $data)
    {
        $where = "product_id = :product_id";
        $params = ['product_id' => $id];

        $this->GenericUpdateMthod($this->table, $data, $where, $params);

        return true;
    }

    /**
     * Update product quantity after an order is placed.
     *
     * @param int $id
     * @param array $data
     * @return bool
     */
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

    /**
     * Update product quantity and purchase price after a purchase.
     *
     * @param int $id
     * @param array $data
     * @return bool
     */
    public function updateByPurchase($id, $data)
    {
        $query = "UPDATE $this->table SET quantity = :quantity WHERE product_id = :id";
        $data[':id'] = $id;
        $this->executeQuery($query, $data);
        return true;
    }

    /**
     * Delete a product.
     *
     * @param int $id
     * @return bool
     */
    public function delete($id)
    {
        $query = "DELETE FROM $this->table WHERE product_id = :id";
        $this->executeQuery($query, [':id' => $id]);
        return true;
    }

    /**
     * Get paginated products.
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
            "SELECT * FROM products LIMIT $limit OFFSET $offset"
        );
    }



    /**
     * Get total product count.
     *
     * @return int
     */
    public function getTotalCount()
    {
        $result = $this->GenericFetchOne("SELECT COUNT(*) as count FROM products");
        return $result['count'];
    }

    public function hasOrderReferences($product_id)
    {
        $sql = "SELECT COUNT(*) as count FROM order_items WHERE product_id = ?";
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
