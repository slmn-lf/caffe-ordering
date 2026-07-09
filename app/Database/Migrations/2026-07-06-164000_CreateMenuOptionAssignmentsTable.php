<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateMenuOptionAssignmentsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'menu_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'group_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addPrimaryKey(['menu_id', 'group_id']);
        $this->forge->addForeignKey('menu_id', 'menus', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('group_id', 'menu_option_groups', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('menu_option_assignments');
    }

    public function down()
    {
        $this->forge->dropTable('menu_option_assignments');
    }
}
