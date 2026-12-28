<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddCampanaFechaIndexes extends Migration
{
    public function up()
    {
        $this->forge->addKey(['id_campana', 'fecha_venta']);
        $this->forge->processIndexes('ventas');

        $this->forge->addKey(['id_campana', 'fecha_venta']);
        $this->forge->processIndexes('ventas_claro');

        $this->forge->addKey(['id_campana', 'fecha_venta']);
        $this->forge->processIndexes('ventas_vodafone');

        $this->forge->addKey(['id_campana', 'fecha_venta']);
        $this->forge->processIndexes('venta_equipos');

        $this->forge->addKey('id_campana');
        $this->forge->processIndexes('usuarios');
    }

    public function down()
    {
        $this->forge->dropKey('ventas', 'id_campana_fecha_venta');
        $this->forge->dropKey('ventas_claro', 'id_campana_fecha_venta');
        $this->forge->dropKey('ventas_vodafone', 'id_campana_fecha_venta');
        $this->forge->dropKey('venta_equipos', 'id_campana_fecha_venta');
        $this->forge->dropKey('usuarios', 'id_campana');
    }
}
