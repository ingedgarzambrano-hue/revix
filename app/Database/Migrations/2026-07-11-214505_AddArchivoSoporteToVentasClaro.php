<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddArchivoSoporteToVentasClaro extends Migration
{
    public function up()
    {
        $this->forge->addColumn('ventas_claro', [
            'archivo_soporte' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
                'after'      => 'observacion_orden',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('ventas_claro', 'archivo_soporte');
    }
}
