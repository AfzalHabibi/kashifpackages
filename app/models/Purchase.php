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
        $query = "
            UPDATE $this->table SET 
                purchaseTitle = :purchaseTitle, 
                purchaseDate = :purchaseDate, 
                description = :description, 
                gate_pass = :gate_pass, 
                gross_amount = :gross_amount, 
                credit = :credit, 
                balance = :balance, 
                purchaseStatus = :purchaseStatus, 
                updated_by = :updated_by 
            WHERE purchase_id = :id
        ";
        $data[':id'] = $id;
        $this->executeQuery($query, $data);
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
        return $this->GenericInsertMethod('purchaseitems', $data);
    }

    /**
     * Get all purchase items.
     *
     * @return array
     */
    public function getAllPurchaseItems()
    {
        return $this->GenericFetchAll("SELECT * FROM purchaseitems");
    }

    /**
     * Get a purchase item by ID.
     *
     * @param int $id
     * @return array|null
     */
    public function getPurchaseItemById($id)
    {
        return $this->GenericFetchOne("SELECT * FROM purchaseitems WHERE id = :id", [':id' => $id]);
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
            UPDATE purchaseitems SET 
                purchaseId = :purchaseId, 
                productId = :productId, 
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
        $query = "DELETE FROM purchaseitems WHERE id = :id";
        $this->executeQuery($query, [':id' => $id]);
        return true;
    }
}