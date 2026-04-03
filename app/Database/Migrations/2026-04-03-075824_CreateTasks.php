<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTasks extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'auto_increment' => true,
                'unsigned' => true
            ],
            'user_id' => [
                'type' => 'INT',
                'unsigned' => true
            ],
            'task_name' => [
                'type' => 'VARCHAR',
                'constraint' => 255
            ],
            'task_type' => [
                'type' => 'ENUM',
                'constraint' => ['Pending', 'Done'],
                'default' => 'Pending'
            ],
        ]);

        $this->forge->addKey('id', true);

        // Foreign key (DOCS WAY)
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE');

        $this->forge->createTable('tasks');
    }

    public function down()
    {
        $this->forge->dropTable('tasks');
    }
}