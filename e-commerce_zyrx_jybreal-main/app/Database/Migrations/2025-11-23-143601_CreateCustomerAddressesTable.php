<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateCustomerAddressesTable extends Migration
{
  public function up()
{
    $this->forge->addField([
        'id' => [
            'type'           => 'BIGINT',
            'unsigned'       => true,
            'auto_increment' => true,
        ],
        'user_id' => [
            'type'     => 'INT',
            'unsigned' => true,
        ],
        'recipient_name' => [
            'type'       => 'VARCHAR',
            'constraint' => 100,
            'null'       => false,
        ],
        'phone' => [
            'type'       => 'VARCHAR',
            'constraint' => 20,
            'null'       => false,
        ],
        'full_address' => [
            'type' => 'TEXT',
            'null' => false,
        ],
        'district' => [
            'type'       => 'VARCHAR',
            'constraint' => 100,
            'null'       => false,
        ],
        'postal_code' => [
            'type'       => 'VARCHAR',
            'constraint' => 10,
            'null'       => false,
        ],
        'province_id' => [
            'type'     => 'INT',
            'unsigned' => true,
            'null'     => false,
        ],
        'city_id' => [
            'type'     => 'INT',
            'unsigned' => true,
            'null'     => false,
        ],
        'is_primary' => [
            'type'       => 'TINYINT',
            'constraint' => 1,
            'default'    => 0,
        ],
        'created_at' => [
            'type' => 'DATETIME',
            'null' => true,
        ],
        'updated_at' => [
            'type' => 'DATETIME',
            'null' => true,
        ],
    ]);

    $this->forge->addKey('id', true);
    $this->forge->createTable('customer_addresses');
}

    public function down()
    {
        $this->forge->dropTable('customer_addresses');
    }
}