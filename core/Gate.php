<?php

class Gate
{
    public static function allows($permission)
    {
        $roleId = $_SESSION['role_id'];
        $permissionModel = new Permission();
       
        // Check if the user has the 'allowAll' permission
        if (self::hasAllowAllPermission($roleId)) {
            return true;
        }
        return $permissionModel->checkPermission($roleId, $permission);
    }
    public static function allowAny(array $permissions): bool
    {
        $roleId = $_SESSION['role_id'];
        $permissionModel = new Permission();

        // Check if the user has the 'allowAll' permission
        // if (self::hasAllowAllPermission($roleId)) {
        //     return true;
        // }

        // Loop through the array of permissions and check if the user has any of them
        foreach ($permissions as $permission) {
            if ($permissionModel->checkPermission($roleId, $permission)) {
                return true; // User has at least one of the required permissions
            }
        }

        // If none of the permissions are granted, return false
        return false;
    }
    private static function hasAllowAllPermission($roleId)
    {
        $permissionModel = new Permission();
        return $permissionModel->checkPermission($roleId, 'allowAll');
    }
}