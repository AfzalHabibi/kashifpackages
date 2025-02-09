<?php

class Expense extends BaseModel
{
    protected $table = 'expenses'; // Name of the orders table

    public function getAll()
    {
        return $this->GenericFetchAll("SELECT * FROM $this->table");
    }

    public function getById($id)
    {
        return $this->GenericFetchOne("SELECT * FROM $this->table WHERE expenseId = ?", [$id]);
    }
    
    public function create($data)
    {
        return $this->GenericInsertMethod($this->table, $data);
    }

    public function update($id, $data)
    {
        $where = "expenseId = :expenseId";
        $params = ['expenseId' => $id];

        $this->GenericUpdateMthod($this->table, $data, $where, $params);

        return true;
    }

    public function delete($id)
    {
        $this->executeQuery("DELETE FROM $this->table WHERE expenseId = ?", [$id]);
        return true;
    }



    // Expense Category

    public function getAllExCategory()
    {
        return $this->GenericFetchAll("SELECT * FROM expense_categories");
    }


    public function getExCategoryById($id)
    {
        return $this->GenericFetchOne("SELECT * FROM expense_categories WHERE exCategoryId = ?", [$id]);
    }
    
    public function createExCategory($data)
    {
        return $this->GenericInsertMethod("expense_categories", $data);
    }

    public function updateExCategory($id, $data)
    {
        $where = "exCategoryId = :exCategoryId";
        $params = ['exCategoryId' => $id];

        $this->GenericUpdateMthod("expense_categories", $data, $where, $params);

        return true;
    }

    public function deleteExCategory($id)
    {
        $this->executeQuery("DELETE FROM expense_categories WHERE exCategoryId = ?", [$id]);
        return true;
    }
}