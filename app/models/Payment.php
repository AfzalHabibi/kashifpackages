<?php

class Payment extends BaseModel
{
    protected $table = 'payments'; // Name of the sales table

    /**
     * Get all Payments.
     *
     * @return array
     */
    public function getAll()
    {
        return $this->GenericFetchAll("SELECT * FROM $this->table");
    }


    /**
     * Get a payment by ID.
     *
     * @param int $id
     * @return array|null
     */
    public function getById($id)
    {
        return $this->GenericFetchOne("SELECT * FROM $this->table WHERE payment_id = ?", [$id]);
    }
    public function getByOrderId($id)
    {
        return $this->GenericFetchAll("SELECT * FROM $this->table WHERE sale_id = :sale_id ", [':sale_id' => $id]);
        
    }
    public function getByPurchaseId($id)
    {
        return $this->GenericFetchAll("SELECT * FROM $this->table WHERE purchase_id = :purchase_id ", [':purchase_id' => $id]);
        
    }
    public function getByCustomerId($customer_id)
    {
        return $this->GenericFetchAll("SELECT * FROM $this->table WHERE customer_id = :customer_id ", [':customer_id' => $customer_id]);
        
    }
    
    /**
     * Create a new Payment.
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
        $where = "payment_id = :payment_id";
        $params = ['payment_id' => $id];

        $this->GenericUpdateMthod($this->table, $data, $where, $params);

        return true;
    }

    /**
     * Delete a Payment.
     *
     * @param int $id
     * @return bool
     */
    public function delete($id)
    {
        $this->executeQuery("DELETE FROM $this->table WHERE payment_id = ?", [$id]);
        return true;
    }
}