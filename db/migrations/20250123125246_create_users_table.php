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
        ->addColumn('user_name', 'string', [
            'limit' => 30,
            'null' => true, // DEFAULT NULL
        ])
        ->addColumn('password', 'string', [
            'limit' => 255,
            'null' => true, // DEFAULT NULL
        ])
        ->addColumn('active', 'boolean', [
            'default' => 1, // DEFAULT 0,
            'null' => true, // DEFAULT NULL
        ])
        ->addColumn('reset_code', 'char', [
            'limit' => 255,
            'null' => true, // DEFAULT NULL
        ])
        ->addColumn('role_id', 'integer', [
            'null' => true, // DEFAULT NULL
        ])
        ->addColumn('salary', 'integer', [
            'null' => true, // DEFAULT NULL
        ])
        ->addColumn('last_login_date', 'timestamp', ['default' => 'CURRENT_TIMESTAMP', 'null' => true])
        ->addColumn('created_by', 'integer', ['signed' => false, 'null' => true])
        ->addColumn('updated_by', 'integer', ['signed' => false, 'null' => true])
        ->addColumn('created_at', 'timestamp', ['default' => 'CURRENT_TIMESTAMP', 'null' => true])
        ->addColumn('updated_at', 'timestamp', ['default' => 'CURRENT_TIMESTAMP', 'update' => 'CURRENT_TIMESTAMP', 'null' => true])
        ->create();
    }

    public function down()
    {
        // Drop the 'users' table
        $this->table('users')->drop()->save();
    }
}