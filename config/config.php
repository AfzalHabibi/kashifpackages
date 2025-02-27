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
        defineConstant('PACKAGE_NAME', 'kashifpackages');
        defineConstant('CURRENCY_SYMBOL1', 'Rs');
        defineConstant('INVOICE_NUMBER', 670);
        defineConstant('COMPANY_ADDRESS', 'NA');
        defineConstant('COMPANY_DETAIL', 'NA');
        defineConstant('COMPANY_FULL_ADDRESS', 'NA');
        defineConstant('COMPANY_PHONE1', 'NA');
        defineConstant('COMPANY_PHONE2', 'NA');
        defineConstant('COMPANY_EMAIL', 'NA');
        defineConstant('COMPANY_GST', 'NA');
        defineConstant('COMPANY_NTN', 'NA');
        defineConstant('BASE_URL', 'https://kashifpackages.corelogix.dev');
        defineConstant('PAGINATION_LIMIT', 10);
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
    defineConstant('PACKAGE_NAME', $settings['package_name'] ?? 'kashifpackages');
    defineConstant('CURRENCY_SYMBOL1', $settings['currency_symbol'] ?? "Rs");
    defineConstant('INVOICE_NUMBER', $settings['invoice_start_number'] ?? 670);
    defineConstant('COMPANY_ADDRESS', $settings['company_address'] ?? "NA");
    defineConstant('COMPANY_DETAIL', $settings['company_detail'] ?? "NA");
    defineConstant('COMPANY_FULL_ADDRESS', $settings['company_full_address'] ?? "NA");
    defineConstant('COMPANY_PHONE1', $settings['company_phone1'] ?? "NA");
    defineConstant('COMPANY_PHONE2', $settings['company_phone2'] ?? "NA");
    defineConstant('COMPANY_EMAIL', $settings['company_email'] ?? "NA");
    defineConstant('COMPANY_GST', $settings['company_gst'] ?? "NA");
    defineConstant('COMPANY_NTN', $settings['company_ntn'] ?? "NA");
    defineConstant('BASE_URL', $settings['site_url'] ?? 'https://kashifpackages.corelogix.dev');
    defineConstant('PAGINATION_LIMIT', 10);
 
    // Close the database connection
    $db->close();
}

// Helper function to safely define constants
function defineConstant($name, $value) {
    if (!defined($name)) {
        define($name, $value);
    }
}

// Load the settings
loadSettingsFromDatabase();
?>
