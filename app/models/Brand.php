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
        return $this->GenericFetchAll("SELECT * FROM brands ORDER BY brandId DESC");
    }

    public function getById($id)
    {
        return $this->GenericFetchOne("SELECT * FROM brands WHERE brandId = :id", [':id' => $id]);
    }

    public function getByName($brandName)
    {
        return $this->GenericFetchOne("SELECT * FROM brands WHERE brandName = :brandName LIMIT 1", [':brandName' => $brandName]);
    }

    public function create($data)
    {
        return $this->GenericInsertMethod('brands', $data);
    }

    public function update($id, $data)
    {
        $this->GenericUpdateMthod('brands', $data, "brandId = :id", [':id' => $id]);
    }

    public function delete($id)
    {
        $this->GenericDeleteMethod('brands', "brandId = :id", [':id' => $id]);
    }
}