<?php

use Phinx\Seed\AbstractSeed;

class InitialDataSeeder extends AbstractSeed
{
    public function run(): void
    {
        // Check if role exists before inserting
        $roleExists = $this->fetchRow("SELECT * FROM roles WHERE name = 'admin'");
        if (!$roleExists) {
            $this->execute(" 
                INSERT INTO roles (name, description, created_at, updated_at, created_by, updated_by)
                VALUES ('admin', 'Admin can do everything', NOW(), NOW(), 1, 1);
            ");
        }

        // Hash password once and use it in query
        $hashedPassword = password_hash('admin123', PASSWORD_BCRYPT);

        // Check if admin user exists before inserting       
         $userExists = $this->fetchRow("SELECT * FROM users WHERE email = 'admin@gmail.com'");
        if (!$userExists) {
            $this->execute(" 
                INSERT INTO users (email, user_name, password, active, reset_code, role_id, created_at, updated_at, created_by, updated_by) 
                VALUES ('admin@gmail.com', 'admin', '{$hashedPassword}', 1, NULL, 1, NOW(), NOW(), 1, 1);
            ");
        }

        // Load permissions from config file
        $permissionsFile = __DIR__ . '/../../config/permissions.php';
        if (!file_exists($permissionsFile)) {
            file_put_contents('error_log.txt', "permissions.php file not found!" . PHP_EOL, FILE_APPEND);
            die("SQL error! Check error_log.txt");
        }
        
        $permissions = require $permissionsFile;
        $uniquePermissions = array_unique(array_values($permissions));

        foreach ($uniquePermissions as $permissionName) {
            if (!empty($permissionName)) {
                $permissionExists = $this->fetchRow("SELECT * FROM permissions WHERE name = '" . addslashes($permissionName) . "'");
                if (!$permissionExists) {
                    $this->execute(" 
                        INSERT INTO permissions (name) VALUES ('" . addslashes($permissionName) . "');
                    ");
                }
            }
        }

        // Fetch permission IDs
        $permissionIds = $this->fetchAll("SELECT id FROM permissions");

        foreach ($permissionIds as $permission) {
            $rolePermissionExists = $this->fetchRow("SELECT * FROM role_permission WHERE role_id = 1 AND permission_id = {$permission['id']}");
            if (!$rolePermissionExists) {
                $this->execute(" 
                    INSERT INTO role_permission (role_id, permission_id) VALUES (1, {$permission['id']});
                ");
            }
        }

        // Insert settings if not exists
        $settings = [
            ['site_url', 'https://kashifpackages.corelogix.dev', 'general'],
            ['currency_symbol', 'Rs', 'general'],
            ['package_name', 'kashifpackages', 'general'],
            ['company_address', '22 Km Lahore Jaranwala Rad Dhamkay Opp Hanif Flour Mill', 'general'],
            ['company_full_address', '26 KM Lahore to Jaranwala Road, Dhamkay ,Opposite Hanif Floor Mills, Main Sharaq Road Sheikhupura', 'general'],
            ['company_phone1', '+92-300-4496598', 'general'],
            ['company_phone2', '+92-333-4167041', 'general'],
            ['company_email', 'kashif.packages@yahoo.com', 'general'],
            ['company_gst', '35401-16833689', 'general'],
            ['company_ntn', '3354848-0', 'general'],
            ['company_detail', 'All Kinds Of Corrugated Box & Packing Tapes', 'general'],
            ['invoice_start_number', '670', 'general'],
        ];

        foreach ($settings as $setting) {
            $settingExists = $this->fetchRow("SELECT * FROM settings WHERE var_name = '" . addslashes($setting[0]) . "'");
            if (!$settingExists) {
                $this->execute(" 
                    INSERT INTO settings (var_name, var_value, `group`) VALUES ('" . addslashes($setting[0]) . "', '" . addslashes($setting[1]) . "', '" . addslashes($setting[2]) . "');
                ");
            }
        }
    }
}
