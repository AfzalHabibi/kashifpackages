<?php

use Phinx\Migration\AbstractMigration;

class CreateExternalUsersTable extends AbstractMigration
{
    public function up()
    {
        // Create the 'external_users' table
        $table = $this->table('external_users', [
            'id' => false, // Disable auto-incrementing primary key
            'primary_key' => ['external_user_id'], // Define 'external_user_id' as the primary key
        ]);

        // Add columns to the table
        $table->addColumn('external_user_id', 'integer', [
            'identity' => true, // Auto-incrementing
            'signed' => false, // UNSIGNED
            'null' => false,
        ])
        ->addColumn('email', 'string', [
            'limit' => 100,
            'null' => true, // DEFAULT NULL
        ])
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
        ->addColumn('created_by', 'integer', ['signed' => false, 'null' => true])
        ->addColumn('updated_by', 'integer', ['signed' => false, 'null' => true])
        ->addColumn('created_at', 'timestamp', ['default' => 'CURRENT_TIMESTAMP', 'null' => true])
        ->addColumn('updated_at', 'timestamp', ['default' => 'CURRENT_TIMESTAMP', 'update' => 'CURRENT_TIMESTAMP', 'null' => true])
        ->create();
    }

    public function down()
    {
        // Drop the 'external_users' table
        $this->table('external_users')->drop()->save();
    }
}