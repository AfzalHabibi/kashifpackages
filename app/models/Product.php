<?php

class Product extends BaseModel
{
    protected $table = 'products'; // Name of the products table

    /**
     * Get all products.
     *
     * @return array
     */
    public function getAll()
    {
        return $this->GenericFetchAll("SELECT * FROM $this->table ORDER BY productId  DESC");
    }

    /**
     * Get a product by ID.
     *
     * @param int $id
     * @return array|null
     */
    public function getById($id)
    {
        return $this->GenericFetchOne("SELECT * FROM $this->table WHERE productId = :id", [':id' => $id]);
    }
    public function getByName($name)
    {
        return $this->GenericFetchOne("SELECT * FROM $this->table WHERE productName = :name", [':name' => $name]);
    }

    /**
     * Get saleable products.
     *
     * @return array
     */
    public function getBySaleAble()
    {
        return $this->GenericFetchAll("SELECT * FROM $this->table WHERE sale_able = :sale_able ORDER BY productId  DESC", [':sale_able' => 1]);
    }
    public function getByOnlySaleAble()
    {
        return $this->GenericFetchAll("SELECT * FROM $this->table WHERE sale_able = :sale_able AND purchase_able = :purchase_able ORDER BY productId  DESC", [':sale_able' => 1,':purchase_able' => 0]);
    }
    public function getAllProduct_recipes()
    {
        return $this->GenericFetchAll("SELECT * FROM product_recipes ORDER BY id  DESC");
    }
    public function getRawProduct_recipes($id)
    {
        return $this->GenericFetchAll("SELECT * FROM product_recipes WHERE newProductId = :newProductId ORDER BY id  DESC",[':newProductId'=>$id]);
    }
    /**
     * Get purchaseable products.
     *
     * @return array
     */
    public function getByPurchaseAble()
    {
        return $this->GenericFetchAll("SELECT * FROM $this->table WHERE purchase_able = :purchase_able ORDER BY productId  DESC", [':purchase_able' => 1]);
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
    // protected function GenericUpdateMthod($table, $data, $where, $params = []);
    public function update($id, $data)
    {
        if ($_SESSION["edittype"] == "editQuant") {
            $set = "quantity = :quantity, updated_by = :updated_by";
        } else if ($_SESSION["edittype"] == "edit") {
            $set = "productName = :productName, description = :description, sale_price = :sale_price, qtyUnit = :qtyUnit,purchase_price = :purchase_price, brandId = :brandId, productType = :productType, ply = :ply, updated_by = :updated_by, size = :size, purchase_able = :purchase_able, sale_able = :sale_able";
        }

        $query = "UPDATE $this->table SET $set WHERE productId = :id";
        $data[':id'] = $id;
        $this->executeQuery($query, $data);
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
        $query = "UPDATE $this->table SET quantity = :quantity WHERE productId = :id";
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
        $query = "UPDATE $this->table SET quantity = :quantity, purchase_price = :purchase_price WHERE productId = :id";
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
        $query = "DELETE FROM $this->table WHERE productId = :id";
        $this->executeQuery($query, [':id' => $id]);
        return true;
    }
}