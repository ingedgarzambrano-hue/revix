<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateMetaAccountsTable extends Migration
{
    public function up()
    {
        if ($this->db->tableExists('meta_accounts')) {
            return;
        }

        $this->forge->addField([
            'id'             => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'business_name'  => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true],
            'ad_account_id'  => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => false],
            'account_name'   => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true],
            'access_token'   => ['type' => 'TEXT', 'null' => false],
            'activo'         => ['type' => 'TINYINT', 'constraint' => 1, 'null' => true, 'default' => 1],
            'created_at'     => ['type' => 'DATETIME', 'null' => true],
            'updated_at'     => ['type' => 'DATETIME', 'null' => true],
        ]);

        $this->forge->addPrimaryKey('id');
        $this->forge->createTable('meta_accounts');
    }

    public function down()
    {
        $this->forge->dropTable('meta_accounts');
    }
}
