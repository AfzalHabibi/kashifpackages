<?php

class Expense extends BaseModel
{
    protected $table = 'expenses'; // Name of the expenses table

    public function getAll()
    {
        return $this->GenericFetchAll("SELECT * FROM $this->table");
    }

    public function getById($id)
    {
        return $this->GenericFetchOne("SELECT * FROM $this->table WHERE expense_id = ?", [$id]);
    }
    
    public function create($data)
    {
        return $this->GenericInsertMethod($this->table, $data);
    }

    public function update($id, $data)
    {
        $where = "expense_id = :expense_id";
        $params = ['expense_id' => $id];

        $this->GenericUpdateMthod($this->table, $data, $where, $params);

        return true;
    }

    public function delete($id)
    {
        $this->executeQuery("DELETE FROM $this->table WHERE expense_id = ?", [$id]);
        return true;
    }

    /**
     * Get paginated expenses.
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
            "SELECT * FROM $this->table ORDER BY expense_id DESC LIMIT $limit OFFSET $offset"
        );
    }

    /**
     * Get total expense_category_name count.
     *
     * @return int
     */
    public function getTotalCount()
    {
        $result = $this->GenericFetchOne("SELECT COUNT(*) as count FROM $this->table");
        return $result['count'];
    }

    // Expense Category

    public function getAllExCategory()
    {
        return $this->GenericFetchAll("SELECT * FROM expense_categories");
    }

    public function getPaginatedExCategory($limit, $offset)
    {
        // Ensure values are integers to prevent SQL injection
        $limit = (int)$limit;
        $offset = (int)$offset;

        // Concatenate directly into the query
        return $this->GenericFetchAll(
            "SELECT * FROM expense_categories ORDER BY expense_category_id DESC LIMIT $limit OFFSET $offset"
        );
    }

    public function getTotalExCategoryCount()
    {
        $result = $this->GenericFetchOne("SELECT COUNT(*) as count FROM expense_categories");
        return $result['count'];
    }

    public function getExCategoryById($id)
    {
        return $this->GenericFetchOne("SELECT * FROM expense_categories WHERE expense_category_id = ?", [$id]);
    }
    
    public function createExCategory($data)
    {
        return $this->GenericInsertMethod("expense_categories", $data);
    }

    public function updateExCategory($id, $data)
    {
        $where = "expense_category_id = :expense_category_id";
        $params = ['expense_category_id' => $id];

        $this->GenericUpdateMthod("expense_categories", $data, $where, $params);

        return true;
    }

    public function deleteExCategory($id)
    {
        $this->executeQuery("DELETE FROM expense_categories WHERE expense_category_id = ?", [$id]);
        return true;
    }
}