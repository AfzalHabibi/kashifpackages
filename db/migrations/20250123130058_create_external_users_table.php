<?php

use Phinx\Migration\AbstractMigration;

class CreateExternalUsersTable extends AbstractMigration
{
    public function up()
    {
        // Create the 'external_users' table
        $table = $this->table('external_users', [
            'id' => false, // Disable auto-incrementing primary key
            'primary_key' => ['ext_userId'], // Define 'ext_userId' as the primary key
            'engine' => 'InnoDB',
            'collation' => 'utf8mb4_general_ci',
        ]);

        // Add columns to the table
        $table->addColumn('ext_userId', 'integer', [
            'identity' => true, // Auto-incrementing
            'signed' => false, // UNSIGNED
            'null' => false,
        ])
        ->addColumn('email', 'string', [
            'limit' => 100,
            'null' => true, // DEFAULT NULL
        ])
        ->addColumn('payments', 'decimal', ['precision' => 50, 'scale' => 2, 'null' => true])
        ->addColumn('fullName', 'string', [
            'limit' => 50,
            'null' => true, // NOT NULL
        ])
        ->addColumn('gst', 'string', [
            'limit' => 15,
            'null' => true, // DEFAULT NULL
        ])
        ->addColumn('ntn', 'string', [
            'limit' => 15,
            'null' => true, // DEFAULT NULL
        ])
        ->addColumn('address', 'string', [
            'limit' => 100, // Limit to 50 characters
            'null' => true, // DEFAULT NULL
        ])
        ->addColumn('usertype', 'string', [
            'limit' => 20,
            'null' => true, // DEFAULT NULL
        ])
        ->addColumn('phone', 'string', [
            'limit' => 15,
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
            'null' => true, // NOT NULL
        ])
        ->addColumn('updated_by', 'integer', [
            'signed' => false, // UNSIGNED
            'null' => true, // DEFAULT NULL
        ])
        ->create();
    }

    public function down()
    {
        // Drop the 'external_users' table
        $this->table('external_users')->drop()->save();
    }
}