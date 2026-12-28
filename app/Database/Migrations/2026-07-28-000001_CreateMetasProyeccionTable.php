<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateMetasProyeccionTable extends Migration
{
    public function up()
    {
        if ($this->db->tableExists('metas_proyeccion')) {
            return;
        }

        $this->forge->addField([
            'id_meta_proyeccion' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'id_campana'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => false],
            'valor'              => ['type' => 'DECIMAL', 'constraint' => '10,2', 'null' => false, 'default' => 6],
            'created_at'         => ['type' => 'DATETIME', 'null' => true],
            'updated_at'         => ['type' => 'DATETIME', 'null' => true],
        ]);

        $this->forge->addPrimaryKey('id_meta_proyeccion');
        $this->forge->addUniqueKey('id_campana');
        $this->forge->createTable('metas_proyeccion');
    }

    public function down()
    {
        $this->forge->dropTable('metas_proyeccion');
    }
}
