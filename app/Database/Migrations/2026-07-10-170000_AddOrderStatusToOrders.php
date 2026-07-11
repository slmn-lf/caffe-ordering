<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddOrderStatusToOrders extends Migration
{
    public function up()
    {
        $this->forge->addColumn('orders', [
            'order_status' => [
                'type'       => 'ENUM',
                'constraint' => ['active', 'completed'],
                'default'    => 'active',
                'after'      => 'payment_status',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('orders', 'order_status');
    }
}
