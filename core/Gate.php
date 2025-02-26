<?php

class Gate
{
    public static function allows($permission)
    {
        $roleId = $_SESSION['role_id'];
        // Check if the user has the 'allowAll' permission
        if (self::hasAllowAllPermission($roleId)) {
            return true;
        }
        return self::checkPermission($permission);
    }

    public static function allowAny(array $permissions): bool
    {
        $roleId = $_SESSION['role_id'];
        // Check if the user has the 'allowAll' permission
        // if (self::hasAllowAllPermission($roleId)) {
        //     return true;
        // }

        // Loop through the array of permissions and check if the user has any of them
        foreach ($permissions as $permission) {
            if (self::checkPermission($permission)) {
                return true; // User has at least one of the required permissions
            }
        }

        // If none of the permissions are granted, return false
        return false;
    }

    private static function hasAllowAllPermission($roleId)
    {
        return self::checkPermission('allowAll');
    }

    private static function checkPermission($permission)
    {
        if (!isset($_SESSION['permissions'])) {
            return false;
        }
        return in_array($permission, array_column($_SESSION['permissions'], 'name'));
    }
}