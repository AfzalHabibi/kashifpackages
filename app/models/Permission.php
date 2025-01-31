<?php

class Permission extends BaseModel
{
    protected $table = 'permissions'; // Name of the permissions table

    /**
     * Check if a role has a specific permission.
     *
     * @param int $roleId
     * @param string $permission
     * @return bool
     */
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

    /**
     * Get all permissions.
     *
     * @return array
     */
    public function getAllPermissions()
    {
        return $this->GenericFetchAll("SELECT * FROM $this->table");
    }

    /**
     * Get a permission by name.
     *
     * @param string $name
     * @return array|null
     */
    public function getPermissionByName($name)
    {
        return $this->GenericFetchOne("SELECT * FROM $this->table WHERE name = ?", [$name]);
    }
}