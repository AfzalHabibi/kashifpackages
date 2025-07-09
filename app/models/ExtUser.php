<?php


class ExtUser extends BaseModel
{
    protected $table = 'external_users'; // Name of the external_users table


    public function getById($id)
    {
        return $this->GenericFetchOne("SELECT * FROM $this->table WHERE external_user_id = :id", [':id' => $id]);
    }

    public function getAll()
    {
        return $this->GenericFetchAll("SELECT * FROM $this->table");
    }

    public function getByUsertype($usertype)
    {
        return $this->GenericFetchAll("SELECT * FROM $this->table WHERE usertype = :usertype", [':usertype' => $usertype]);
    }


    public function getFilteredByUsertype($usertype, $search, $limit, $offset)
    {
        $where = "usertype = :usertype";
        $params = [':usertype' => $usertype];

        if (!empty($search)) {
            $where .= " AND (fullName LIKE :search OR email LIKE :search OR phone LIKE :search OR address LIKE :search)";
            $params[':search'] = '%' . $search . '%';
        }

        $sql = "SELECT * FROM $this->table WHERE $where LIMIT $limit OFFSET $offset";
        return $this->GenericFetchAll($sql, $params);
    }

    public function getFilteredCountByUsertype($usertype, $search)
    {
        $where = "usertype = :usertype";
        $params = [':usertype' => $usertype];

        if (!empty($search)) {
            $where .= " AND (fullName LIKE :search OR email LIKE :search OR phone LIKE :search OR address LIKE :search)";
            $params[':search'] = '%' . $search . '%';
        }

        $sql = "SELECT COUNT(*) as count FROM $this->table WHERE $where";
        $result = $this->GenericFetchOne($sql, $params);
        return $result['count'];
    }

    public function getPaginatedByUsertype($usertype, $limit, $offset)
    {
        // Ensure values are integers to prevent SQL injection
        $limit = (int)$limit;
        $offset = (int)$offset;

        // Concatenate directly into the query
        return $this->GenericFetchAll(
            "SELECT * FROM $this->table WHERE usertype = :usertype LIMIT $limit OFFSET $offset",
            [':usertype' => $usertype]
        );
    }
    public function getFilteredLedger($customerId, $filters)
    {
        $where = [];
        $params = [':customer_id' => $customerId];

        if (!empty($filters['transaction_date'])) {
            $where[] = "DATE(transaction_date) = :transaction_date";
            $params[':transaction_date'] = $filters['transaction_date'];
        }
        if (!empty($filters['status'])) {
            $where[] = "status = :status";
            $params[':status'] = $filters['status'];
        }
        if (!empty($filters['debit'])) {
            $where[] = "debit = :debit";
            $params[':debit'] = $filters['debit'];
        }
        if (!empty($filters['credit'])) {
            $where[] = "credit = :credit";
            $params[':credit'] = $filters['credit'];
        }

        $whereSql = $where ? 'AND ' . implode(' AND ', $where) : '';

        $query = "
        SELECT * FROM (
            SELECT 
               CONCAT('Order#', o.sale_id) as type,
               'Sale Invoice' as invoice_type,
                o.sale_id as transaction_id,
                o.sale_date as transaction_date,
                o.invoice_number as reference_no,
                o.gross_amount as debit,
                0 as credit,
                o.sale_status as status,
                CONCAT('Order#', o.sale_id,' ',o.description) as description,
                o.sale_date as created_at
            FROM sales o
            WHERE o.customer_id = :customer_id

            UNION ALL

            SELECT 
                CONCAT('Purchase#', p.purchase_id) as type,
                'Purchase Invoice' as invoice_type,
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
                CONCAT('Payment# ',pay.payment_id,' (', UPPER(pay.payment_method), ')') as type,
                'Payment' as invoice_type,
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
        ) ledger
        WHERE 1=1 $whereSql
        ORDER BY created_at DESC
    ";

        return $this->GenericFetchAll($query, $params);
    }

    public function getTotalCountByUsertype($usertype)
    {
        $result = $this->GenericFetchOne(
            "SELECT COUNT(*) as count FROM $this->table WHERE usertype = :usertype",
            [':usertype' => $usertype]
        );
        return $result['count'];
    }

    public function create($data)
    {
        return $this->GenericInsertMethod($this->table, $data);
    }

    public function update($id, $data)
    {
        $query = "UPDATE $this->table SET email = :email, fullName = :fullName, gst = :gst, ntn = :ntn, usertype = :usertype, phone = :phone, address = :address, updated_by = :updated_by WHERE external_user_id = :external_user_id";
        $data[':external_user_id'] = $id;
        $this->executeQuery($query, $data);
        return true;
    }

    public function delete($id)
    {
        $query = "DELETE FROM $this->table WHERE external_user_id = :external_user_id";
        $this->executeQuery($query, [':external_user_id' => $id]);
        return true;
    }

    public function getCustomerLedger($customerId)
    {
        $query = "
        SELECT 
        CONCAT('Order#', o.sale_id) as type,
        'Sale Invoice' as invoice_type,
        o.sale_id as transaction_id,
        o.sale_date as transaction_date,
        o.invoice_number as reference_no,
        o.invoice_number as sales_invoice_no,
        o.balance as debit,
        0 as credit,
        o.sale_status as status,
        CONCAT('Order#', o.sale_id,' ',o.description) as description,
        o.sale_date as created_at,
        o.sales_tax,
        o.income_tax,
        o.gross_amount,
        o.amout_with_taxes
        FROM sales o
        WHERE o.customer_id = :customer_id

        UNION ALL

        SELECT 
        CONCAT('Purchase#', p.purchase_id) as type,
        'Purchase Invoice' as invoice_type,
        p.purchase_id as transaction_id,
        p.purchase_date as transaction_date,
        p.purchase_id as reference_no,
        NULL as sales_invoice_no,
        0 as debit,
        0 as credit,
        p.purchase_status as status,
        p.description as description,
        p.purchase_date as created_at,
        NULL as sales_tax,
        NULL as income_tax,
        NULL as gross_amount,
        NULL as amout_with_taxes
        FROM purchase p
        WHERE p.customer_id = :customer_id

        UNION ALL

        SELECT 
        CONCAT('Payment#',pay.payment_id, ' (', UPPER(pay.payment_method), ')') as type,
        'Payment Invoice' as invoice_type,
        pay.payment_id as transaction_id,
        pay.payment_date as transaction_date,
        pay.reference_number as reference_no,
        NULL as sales_invoice_no,
        0 as debit,
        pay.amount as credit,
        pay.status as status,
        pay.description as description,
        pay.created_at as created_at,
        NULL as sales_tax,
        NULL as income_tax,
        NULL as gross_amount,
        NULL as amout_with_taxes
        FROM payments pay
        WHERE pay.customer_id = :customer_id
        ORDER BY created_at ASC";

        return $this->GenericFetchAll($query, [':customer_id' => $customerId]);
    }
}
