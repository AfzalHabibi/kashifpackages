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

    public function getTotalCount()
    {
        $result = $this->GenericFetchOne("SELECT COUNT(*) as count FROM $this->table");
        return $result['count'];
    }
}

class Department extends BaseModel
{
    protected $table = 'departments'; // Name of the departments table

    public function getAll()
    {
        return $this->GenericFetchAll("SELECT * FROM $this->table");
    }

    public function getById($id)
    {
        return $this->GenericFetchOne("SELECT * FROM $this->table WHERE id = ?", [$id]);
    }
    
    public function create($data)
    {
        return $this->GenericInsertMethod($this->table, $data);
    }

    public function update($id, $data)
    {
        $where = "id = :id";
        $params = ['id' => $id];

        $this->GenericUpdateMthod($this->table, $data, $where, $params);

        return true;
    }

    public function delete($id)
    {
        $this->executeQuery("DELETE FROM $this->table WHERE id = ?", [$id]);
        return true;
    }

    public function getPaginated($limit, $offset)
    {
        // Ensure values are integers to prevent SQL injection
        $limit = (int)$limit;
        $offset = (int)$offset;

        // Concatenate directly into the query
        return $this->GenericFetchAll(
            "SELECT * FROM $this->table ORDER BY id DESC LIMIT $limit OFFSET $offset"
        );
    }

    public function getTotalCount()
    {
        $result = $this->GenericFetchOne("SELECT COUNT(*) as count FROM $this->table");
        return $result['count'];
    }
}