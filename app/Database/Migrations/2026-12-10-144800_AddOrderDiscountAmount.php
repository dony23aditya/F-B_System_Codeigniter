<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddOrderDiscountAmount extends Migration
{
    public function up()
    {
        if (! $this->db->fieldExists('discount_amount', 'orders')) {
            $this->forge->addColumn('orders', [
                'discount_amount' => [
                    'type' => 'DECIMAL',
                    'constraint' => '12,2',
                    'unsigned' => true,
                    'default' => 0,
                    'after' => 'subtotal',
                ],
            ]);
        }
    }

    public function down()
    {
        // Keep order history intact if this migration is rolled back.
    }
}
