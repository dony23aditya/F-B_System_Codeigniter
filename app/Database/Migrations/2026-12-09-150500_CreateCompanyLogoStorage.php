<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateCompanyLogoStorage extends Migration
{
    public function up()
    {
        if ($this->db->tableExists('company_logos')) {
            return;
        }

        $this->forge->addField([
            'company_id' => ['type' => 'BIGINT', 'unsigned' => true],
            'mime_type' => ['type' => 'VARCHAR', 'constraint' => 32],
            'image_data' => ['type' => 'MEDIUMBLOB'],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('company_id', true);
        $this->forge->createTable('company_logos', true);
    }

    public function down()
    {
        // Non-destructive: retain uploaded company identity assets.
    }
}
