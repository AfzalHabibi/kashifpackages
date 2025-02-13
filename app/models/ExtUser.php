<?php


class ExtUser extends BaseModel
{
    protected $table = 'external_users'; // Name of the external_users table

    /**
     * Get a user by ID.
     *
     * @param int $id
     * @return array|null
     */
    public function getById($id)
    {
        return $this->GenericFetchOne("SELECT * FROM $this->table WHERE external_user_id = :id", [':id' => $id]);
    }

    /**
     * Get all users.
     *
     * @return array
     */
    public function getAll()
    {
        return $this->GenericFetchAll("SELECT * FROM $this->table ORDER BY external_user_id  DESC");
    }

    /**
     * Get users by user type.
     *
     * @param string $usertype
     * @return array
     */
    public function getByUsertype($usertype)
    {
        return $this->GenericFetchAll("SELECT * FROM $this->table WHERE usertype = :usertype ORDER BY external_user_id  DESC" , [':usertype' => $usertype]);
    }

    /**
     * Get paginated users by user type.
     *
     * @param string $usertype
     * @param int $limit
     * @param int $offset
     * @return array
     */
    public function getPaginatedByUsertype($usertype, $limit, $offset)
    {
        // Ensure values are integers to prevent SQL injection
        $limit = (int)$limit;
        $offset = (int)$offset;

        // Concatenate directly into the query
        return $this->GenericFetchAll(
            "SELECT * FROM $this->table WHERE usertype = :usertype ORDER BY external_user_id DESC LIMIT $limit OFFSET $offset",
            [':usertype' => $usertype]
        );
    }

    /**
     * Get total user count by user type.
     *
     * @param string $usertype
     * @return int
     */
    public function getTotalCountByUsertype($usertype)
    {
        $result = $this->GenericFetchOne(
            "SELECT COUNT(*) as count FROM $this->table WHERE usertype = :usertype",
            [':usertype' => $usertype]
        );
        return $result['count'];
    }

    /**
     * Create a new user.
     *
     * @param array $data
     * @return string
     */
    public function create($data)
    {
        return $this->GenericInsertMethod($this->table, $data);
    }

    /**
     * Update a user.
     *
     * @param int $id
     * @param array $data
     * @return bool
     */
    public function update($id, $data)
    {
        $query = "UPDATE $this->table SET email = :email, fullName = :fullName, gst = :gst, ntn = :ntn, usertype = :usertype, phone = :phone, address = :address, updated_by = :updated_by WHERE external_user_id = :external_user_id";
        $data[':external_user_id'] = $id;
        $this->executeQuery($query, $data);
        return true;
    }

    /**
     * Delete a user.
     *
     * @param int $id
     * @return bool
     */
    public function delete($id)
    {
        $query = "DELETE FROM $this->table WHERE external_user_id = :external_user_id";
        $this->executeQuery($query, [':external_user_id' => $id]);
        return true;
    }

    /**
     * Get customer ledger.
     *
     * @param int $customerId
     * @return array
     */
    public function getCustomerLedger($customerId)
    {
        $query = "
            SELECT 
                'Sale Invoice' as type,
                o.order_id as transaction_id,
                o.order_date as transaction_date,
                o.invoice_number as reference_no,
                o.gross_amount as debit,
                0 as credit,
                o.order_status as status,
                CONCAT('Order#', o.order_id,' ',o.description) as description,
                o.order_date as created_at
            FROM orders o
            WHERE o.customer_id = :customer_id

            UNION ALL

            SELECT 
                'Purchase Invoice' as type,
                p.purchase_id as transaction_id,
                p.purchase_date as transaction_date,
                p.purchase_id as reference_no,
                0 as debit,
                p.gross_amount as credit,
                p.purchase_status as status,
                p.description as description,
                p.purchase_date as created_at
            FROM purchase p
            WHERE p.customer_id = :customer_id

            UNION ALL

            SELECT 
                CONCAT('Payment (', UPPER(pay.payment_method), ')') as type,
                pay.payment_id as transaction_id,
                pay.payment_date as transaction_date,
                pay.reference_number as reference_no,
                0 as debit,
                pay.amount as credit,
                pay.status as status,
                pay.description as description,
                pay.created_at as created_at
            FROM payments pay
            WHERE pay.customer_id = :customer_id

            ORDER BY created_at DESC";

        return $this->GenericFetchAll($query, [':customer_id' => $customerId]);
    }
}