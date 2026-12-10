<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddCompanyProfileFields extends Migration
{
    public function up()
    {
        $fields = [
            'logo_path' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'address' => ['type' => 'TEXT', 'null' => true],
            'province' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'city' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'district' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'postal_code' => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
            'phone' => ['type' => 'VARCHAR', 'constraint' => 40, 'null' => true],
            'email' => ['type' => 'VARCHAR', 'constraint' => 190, 'null' => true],
            'website' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'npwp' => ['type' => 'VARCHAR', 'constraint' => 40, 'null' => true],
            'nib' => ['type' => 'VARCHAR', 'constraint' => 40, 'null' => true],
            'owner_name' => ['type' => 'VARCHAR', 'constraint' => 160, 'null' => true],
            'person_in_charge' => ['type' => 'VARCHAR', 'constraint' => 160, 'null' => true],
            'language' => ['type' => 'VARCHAR', 'constraint' => 32, 'null' => true],
        ];

        $missing = [];
        foreach ($fields as $name => $definition) {
            if (! $this->db->fieldExists($name, 'companies')) {
                $missing[$name] = $definition;
            }
        }

        if ($missing !== []) {
            $this->forge->addColumn('companies', $missing);
        }
    }

    public function down()
    {
        // Non-destructive: preserve company profile data in the shared database.
    }
}
