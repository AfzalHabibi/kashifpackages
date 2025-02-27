<?php

class Permission extends BaseModel
{
    protected $table = 'permissions'; // Name of the permissions table

    public function checkPermission($roleId, $permission)
    {    
        $query = "
            SELECT * FROM role_permission rp 
            JOIN permissions p ON rp.permission_id = p.id 
            WHERE rp.role_id = ? AND p.name = ?
        ";
        $result = $this->GenericFetchOne($query, [$roleId, $permission]);
        return $result !== null;
    }

    public function getAllPermissions()
    {
        return $this->GenericFetchAll("SELECT * FROM $this->table ORDER BY name");
    }

    public function getPermissionByName($name)
    {
        return $this->GenericFetchOne("SELECT * FROM $this->table WHERE name = ?", [$name]);
    }

}