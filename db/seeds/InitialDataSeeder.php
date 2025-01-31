<?php

use Phinx\Seed\AbstractSeed;

class InitialDataSeeder extends AbstractSeed
{
    public function run(): void
    {
        // Insert roles (Ignore duplicates)
        $this->execute("
            INSERT INTO roles (name, description, created_at, updated_at, created_by, updated_by)
            VALUES ('admin', 'Admin can do everything', NOW(), NOW(), 1, 1)
            ON DUPLICATE KEY UPDATE updated_at = NOW();
        ");

        // Hash password once and use it in query to avoid SQL injection
        $hashedPassword = password_hash('admin123', PASSWORD_BCRYPT);

        // Insert users (Ignore duplicates)
        $this->execute(" 
            INSERT INTO users (email, userName, password, active, resetCode, role_id, created_at, updated_at, created_by, updated_by) 
            VALUES ('admin@gmail.com', 'admin', '{$hashedPassword}', 1, NULL, 1, NOW(), NOW(), 1, 1) 
            ON DUPLICATE KEY UPDATE updated_at = NOW(); 
        ");

        // Load permissions from config file (Ensure file exists)
        $permissionsFile = __DIR__ . '/../../config/permissions.php';
        if (!file_exists($permissionsFile)) {
            file_put_contents('error_log.txt', "permissions.php file not found!" . PHP_EOL, FILE_APPEND);
            die("SQL error! Check error_log.txt");
        }

        $permissions = require $permissionsFile;

        // Get unique permission names
        $uniquePermissions = array_unique(array_values($permissions));

        // Insert permissions in batches of 100 to avoid large query size issues
        $batchSize = 100;
        $permissionValues = [];
        foreach ($uniquePermissions as $permissionName) {
            if (!empty($permissionName)) {
                $permissionValues[] = "('" . addslashes($permissionName) . "')";
            }
        }

        $chunks = array_chunk($permissionValues, $batchSize); // Split array into chunks

        foreach ($chunks as $chunk) {
            $query = "INSERT INTO permissions (name) VALUES " . implode(',', $chunk) . " 
                      ON DUPLICATE KEY UPDATE name = name";
            try {
                $this->execute($query);
            } catch (\Exception $e) {
                file_put_contents('error_log.txt', $e->getMessage() . PHP_EOL, FILE_APPEND);
                die("SQL error! Check error_log.txt");
            }
        }

        // Fetch permission IDs after insertion
        $permissionIds = $this->fetchAll("SELECT id FROM permissions");

        // Assign all permissions to the admin role
        $rolePermissionValues = [];
        foreach ($permissionIds as $permission) {
            $rolePermissionValues[] = "(1, {$permission['id']})";
        }

        // Insert role-permission assignments in batches
        $rolePermissionChunks = array_chunk($rolePermissionValues, $batchSize); // Split into smaller chunks

        foreach ($rolePermissionChunks as $chunk) {
            $query = "INSERT INTO role_permission (role_id, permission_id) VALUES " . implode(',', $chunk) . "
                      ON DUPLICATE KEY UPDATE permission_id = permission_id";
            try {
                $this->execute($query);
            } catch (\Exception $e) {
                file_put_contents('error_log.txt', $e->getMessage() . PHP_EOL, FILE_APPEND);
                die("SQL error! Check error_log.txt");
            }
        }

        // Insert settings (Ignore duplicates)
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

        $settingValues = [];
        foreach ($settings as $setting) {
            $settingValues[] = "('" . addslashes($setting[0]) . "', '" . addslashes($setting[1]) . "', '" . addslashes($setting[2]) . "')";
        }

        if (!empty($settingValues)) {
            $query = "INSERT INTO settings (var_name, var_value, `group`) VALUES " . implode(',', $settingValues) . "
                      ON DUPLICATE KEY UPDATE var_value = VALUES(var_value)";
            $this->execute($query);
        }
    }
}
