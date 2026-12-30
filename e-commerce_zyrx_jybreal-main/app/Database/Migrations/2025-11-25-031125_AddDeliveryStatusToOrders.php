<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddDeliveryStatusToOrders extends Migration
{
    public function up()
    {
        $this->forge->addColumn('orders', [
            'delivery_status' => [
                'type'       => 'ENUM',
                'constraint' => ['processing', 'shipped', 'delivered'],
                'default'    => 'processing',
                'null'       => false,
                'after'      => 'status' // taruh setelah kolom status
            ],
            'delivered_at' => [
                'type'       => 'DATETIME',
                'null'       => true,
                'after'      => 'delivery_status'
            ]
        ]);

        // Update semua order yang sudah paid jadi processing
        $db = \Config\Database::connect();
        $db->query("UPDATE orders SET delivery_status = 'processing' WHERE status = 'paid'");
    }

    public function down()
    {
        $this->forge->dropColumn('orders', 'delivery_status');
        $this->forge->dropColumn('orders', 'delivered_at');
    }
}