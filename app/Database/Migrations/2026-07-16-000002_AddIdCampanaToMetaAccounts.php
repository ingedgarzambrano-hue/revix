<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddIdCampanaToMetaAccounts extends Migration
{
    public function up()
    {
        if ($this->db->fieldExists('id_campana', 'meta_accounts')) {
            return;
        }

        $this->forge->addColumn('meta_accounts', [
            'id_campana' => [
                'type'       => 'INT',
                'constraint' => 11,
                'null'       => false,
                'after'      => 'access_token',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('meta_accounts', 'id_campana');
    }
}
