<?php

class Home extends BaseModel
{
    public function getAllSetting()
    {
        // ORDER BY id DESC"
        return $this->GenericFetchAll("SELECT * FROM settings");
    }

    public function getById($id)
    {
        return $this->GenericFetchOne("SELECT * FROM brands WHERE brand_id = :id", [':id' => $id]);
    }

    public function getsettingByName($var_name)
    {
        return $this->GenericFetchOne("SELECT * FROM settings WHERE var_name = :var_name LIMIT 1", [':var_name' => $var_name]);
    }

    public function create($data)
    {
        return $this->GenericInsertMethod('settings', $data);
    }

    public function updateSetting($var_name, $data)
    {
        $this->GenericUpdateMthod('settings', $data, "var_name = :var_name", [':var_name' => $var_name]);
    }

}