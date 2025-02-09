<?php

use Phinx\Migration\AbstractMigration;

class CreateUsersTable extends AbstractMigration
{
    public function up()
    {
        // Create the 'users' table
        $table = $this->table('users', [
            'id' => false, // Disable auto-incrementing primary key
            'primary_key' => ['user_id'], // Define 'user_id' as the primary key
            'engine' => 'InnoDB',
            'collation' => 'utf8mb4_unicode_ci',
        ]);

        // Add columns to the table
        $table->addColumn('user_id', 'integer', [
            'identity' => true, // Auto-incrementing
            'signed' => false, // UNSIGNED
            'null' => false,
        ])
        ->addColumn('email', 'string', [
            'limit' => 100,
            'null' => true, // DEFAULT NULL
        ])
        ->addColumn('userName', 'string', [
            'limit' => 30,
            'null' => true, // DEFAULT NULL
        ])
        ->addColumn('password', 'string', [
            'limit' => 255,
            'null' => true, // DEFAULT NULL
        ])
        ->addColumn('active', 'boolean', [
            'default' => 0, // DEFAULT 0
        ])
        ->addColumn('resetCode', 'char', [
            'limit' => 255,
            'null' => true, // DEFAULT NULL
        ])
        ->addColumn('role_id', 'integer', [
            'null' => true, // DEFAULT NULL
        ])
        ->addColumn('created_at', 'timestamp', [
            'default' => 'CURRENT_TIMESTAMP', // DEFAULT current_timestamp()
        ])
        ->addColumn('updated_at', 'timestamp', [
            'default' => 'CURRENT_TIMESTAMP', // DEFAULT current_timestamp()
            'update' => 'CURRENT_TIMESTAMP', // ON UPDATE current_timestamp()
        ])
        ->addColumn('created_by', 'integer', [
            'signed' => false, // UNSIGNED
            'null' => true, // DEFAULT NULL
        ])
        ->addColumn('updated_by', 'integer', [
            'signed' => false, // UNSIGNED
            'null' => true, // DEFAULT NULL
        ])
        ->create();
    }

    public function down()
    {
        // Drop the 'users' table
        $this->table('users')->drop()->save();
    }
}