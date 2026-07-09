<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddTokenToOrders extends Migration
{
    public function up()
    {
        $this->forge->addColumn('orders', [
            'token' => [
                'type'       => 'VARCHAR',
                'constraint' => 12,
                'null'       => true,
                'after'      => 'total',
            ],
        ]);

        $this->forge->addKey('token');
    }

    public function down()
    {
        $this->forge->dropColumn('orders', 'token');
    }
}