<?php
// Database credentials
define('DB_HOST', 'localhost');
define('DB_NAME', 'kashifpackages');
define('DB_USER', 'root');
define('DB_PASS', 'brk@1234');

// Function to load settings from the database
function loadSettingsFromDatabase() {
    // Connect to the database
    $db = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

    // Check connection
    if ($db->connect_error) {
        die("Connection failed: " . $db->connect_error);
    }

    // Check if the `settings` table exists
    $checkTable = $db->query("SHOW TABLES LIKE 'settings'");
    if ($checkTable->num_rows == 0) {
        // Table doesn't exist, set default values
        define('PACKAGE_NAME', 'kashifpackages');
        define('CURRENCY_SYMBOL', 'Rs');
        define('INVOICE_NUMBER', 670);
        define('COMPANY_ADDRESS', 'NA');
        define('COMPANY_DETAIL', 'NA');
        define('COMPANY_FULL_ADDRESS', 'NA');
        define('COMPANY_PHONE1', 'NA');
        define('COMPANY_PHONE2', 'NA');
        define('COMPANY_EMAIL', 'NA');
        define('COMPANY_GST', 'NA');
        define('COMPANY_NTN', 'NA');
        define('BASE_URL', 'https://kashifpackages.corelogix.dev');
        return;
    }

    // Fetch settings from the database
    $settings = [];
    $result = $db->query("SELECT var_name, var_value FROM settings");

    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $settings[$row['var_name']] = $row['var_value'];
        }
    }

    // Define constants based on the fetched settings
    define('PACKAGE_NAME', $settings['package_name'] ?? 'kashifpackages');
    define('CURRENCY_SYMBOL', $settings['currency_symbol'] ?? 'Rs');
    define('INVOICE_NUMBER', $settings['invoice_start_number'] ?? 670);
    define('COMPANY_ADDRESS', $settings['company_address'] ?? "NA");
    define('COMPANY_DETAIL', $settings['company_detail'] ?? "NA");
    define('COMPANY_FULL_ADDRESS', $settings['company_full_address'] ?? "NA");
    define('COMPANY_PHONE1', $settings['company_phone1'] ?? "NA");
    define('COMPANY_PHONE2', $settings['company_phone2'] ?? "NA");
    define('COMPANY_EMAIL', $settings['company_email'] ?? "NA");
    define('COMPANY_GST', $settings['company_gst'] ?? "NA");
    define('COMPANY_NTN', $settings['company_ntn'] ?? "NA");
    define('BASE_URL', $settings['site_url'] ?? 'https://kashifpackages.corelogix.dev');

    // Close the database connection
    $db->close();
}

// Load the settings
loadSettingsFromDatabase();
