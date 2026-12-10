<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddOutletManagementFields extends Migration
{
    public function up()
    {
        $fields = [
            'email' => ['type' => 'VARCHAR', 'constraint' => 190, 'null' => true],
            'manager_name' => ['type' => 'VARCHAR', 'constraint' => 160, 'null' => true],
            'opening_time' => ['type' => 'TIME', 'null' => true],
            'closing_time' => ['type' => 'TIME', 'null' => true],
            'operating_days' => ['type' => 'TEXT', 'null' => true],
            'table_count' => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'area_count' => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'primary_kitchen' => ['type' => 'VARCHAR', 'constraint' => 160, 'null' => true],
            'warehouse_name' => ['type' => 'VARCHAR', 'constraint' => 160, 'null' => true],
        ];

        $missing = [];
        foreach ($fields as $name => $definition) {
            if (! $this->db->fieldExists($name, 'outlets')) {
                $missing[$name] = $definition;
            }
        }

        if ($missing !== []) {
            $this->forge->addColumn('outlets', $missing);
        }
    }

    public function down()
    {
        // Non-destructive: preserve outlet configuration in the shared database.
    }
}
