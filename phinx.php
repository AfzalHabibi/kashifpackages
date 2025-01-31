<?php
require __DIR__ . '/config/config.php';
return [
    'paths' => [
        'migrations' => '%%PHINX_CONFIG_DIR%%/db/migrations', // Path to migrations
        'seeds' => '%%PHINX_CONFIG_DIR%%/db/seeds',           // Path to seeders
    ],
    'environments' => [
        'default_migration_table' => 'phinxlog',           // Table to track migrations
        'default_environment' => 'development',
        'development' => [
            'adapter' => 'mysql',                          // Database adapter (e.g., mysql, pgsql, sqlite)
            'host' => DB_HOST,                             // Use the same DB_HOST as in your Database class
            'name' => DB_NAME,                             // Use the same DB_NAME as in your Database class
            'user' => DB_USER,                             // Use the same DB_USER as in your Database class
            'pass' => DB_PASS,                             // Use the same DB_PASS as in your Database class
            'port' => 3306,                                // Database port
            'charset' => 'utf8mb4',                        // Database charset
        ],
        // Add other environments (e.g., production, testing) if needed
    ],
];