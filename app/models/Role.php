<?php

class Role extends BaseModel
{
    protected $table = 'roles'; // Name of the roles table

    /**
     * Get all roles.
     *
     * @return array
     */
    public function getAll()
    {
        return $this->GenericFetchAll("SELECT * FROM $this->table");
    }

    /**
     * Get a role by ID.
     *
     * @param int $id
     * @return array|null
     */
    public function getById($id)
    {
        return $this->GenericFetchOne("SELECT * FROM $this->table WHERE id = ?", [$id]);
    }

    /**
     * Get a role by name.
     *
     * @param string $name
     * @return array|null
     */
    public function getByRoleName($name)
    {
        return $this->GenericFetchOne("SELECT * FROM $this->table WHERE name = ?", [$name]);
    }

    /**
     * Create a new role.
     *
     * @param array $data
     * @return string
     */
    public function create($data)
    {
        return $this->GenericInsertMethod($this->table, $data);
    }

    /**
     * Update a role.
     *
     * @param int $id
     * @param array $data
     * @return bool
     */
    public function update($id, $data)
    {
        $query = "UPDATE $this->table SET name = ?, description = ? WHERE id = ?";
        $this->executeQuery($query, [$data['name'], $data['description'], $id]);
        return true;
    }

    /**
     * Delete a role.
     *
     * @param int $id
     * @return bool
     */
    public function delete($id)
    {
        $this->executeQuery("DELETE FROM role_permission WHERE role_id = ?", [$id]);
        $this->executeQuery("DELETE FROM $this->table WHERE id = ?", [$id]);
        return true;
    }

    /**
     * Assign permissions to a role.
     *
     * @param int $roleId
     * @param array $permissionNames
     * @return void
     */
    public function assignPermissionsToRole($roleId, $permissionNames)
    {
        // Delete existing permissions for the role
        $this->executeQuery("DELETE FROM role_permission WHERE role_id = ?", [$roleId]);

        // Assign new permissions
        foreach ($permissionNames as $permissionName) {
            $permission = $this->getPermissionByName($permissionName);
            if ($permission) {
                $this->executeQuery("INSERT INTO role_permission (role_id, permission_id) VALUES (?, ?)", [$roleId, $permission['id']]);
            }
        }
    }

    /**
     * Get permissions assigned to a role.
     *
     * @param int $roleId
     * @return array
     */
    public function getPermissionsByRoleId($roleId)
    {
        $query = "
            SELECT p.name FROM permissions p
            JOIN role_permission rp ON p.id = rp.permission_id
            WHERE rp.role_id = ?
        ";
        $results = $this->GenericFetchAll($query, [$roleId]);
        return $results;
    }

    /**
     * Check if a role has a specific permission.
     *
     * @param int $roleId
     * @param string $permissionName
     * @return bool
     */
    public function hasPermission($roleId, $permissionName)
    {
        $result = $this->GenericFetchOne("
            SELECT p.* FROM permissions p
            JOIN role_permission rp ON p.id = rp.permission_id
            WHERE rp.role_id = ? AND p.name = ?
        ", [$roleId, $permissionName]);
        return $result !== null;
    }

    /**
     * Get a permission by name.
     *
     * @param string $name
     * @return array|null
     */
    public function getPermissionByName($name)
    {
        return $this->GenericFetchOne("SELECT * FROM permissions WHERE name = ?", [$name]);
    }

    /**
     * Check if role is in use by any users
     *
     * @param int $roleId
     * @return bool
     */
    public function isRoleInUse($roleId)
    {
        $result = $this->GenericFetchOne(
            "SELECT COUNT(*) as count FROM users WHERE role_id = :role_id",
            [':role_id' => $roleId]
        );
        return $result['count'] > 0;
    }
}