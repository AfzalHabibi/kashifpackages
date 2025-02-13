<?php

class Brand extends BaseModel
{
    public function getNextBrandId()
    {
        $stmt = $this->conn->query("SHOW TABLE STATUS LIKE 'brands'");
        $tableStatus = $stmt->fetch(PDO::FETCH_ASSOC);
        return $tableStatus['Auto_increment'];
    }

    public function getAll()
    {
        // ORDER BY id DESC"
        return $this->GenericFetchAll("SELECT * FROM brands ORDER BY brand_id DESC");
    }

    public function getById($id)
    {
        return $this->GenericFetchOne("SELECT * FROM brands WHERE brand_id = :id", [':id' => $id]);
    }

    public function getByName($brand_name)
    {
        return $this->GenericFetchOne("SELECT * FROM brands WHERE brand_name = :brand_name LIMIT 1", [':brand_name' => $brand_name]);
    }

    public function create($data)
    {
        return $this->GenericInsertMethod('brands', $data);
    }

    public function update($id, $data)
    {
        $this->GenericUpdateMthod('brands', $data, "brand_id = :id", [':id' => $id]);
    }

    public function delete($id)
    {
        $this->GenericDeleteMethod('brands', "brand_id = :id", [':id' => $id]);
    }
}