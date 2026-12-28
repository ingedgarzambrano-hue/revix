<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateVentasClaroTable extends Migration
{
    public function up()
    {
        if ($this->db->tableExists('ventas_claro')) {
            return;
        }

        $this->forge->addField([
            'id_venta'             => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'fecha_venta'          => ['type' => 'DATE', 'null' => true],
            'id_agente'            => ['type' => 'INT', 'constraint' => 11, 'null' => true],
            'tipo_venta'           => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
            'tipo_cliente'         => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
            'cliente_nombre'       => ['type' => 'VARCHAR', 'constraint' => 200, 'null' => true],
            'tipo_documento'       => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'fecha_nacimiento'     => ['type' => 'DATE', 'null' => true],
            'documento_numero'     => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
            'sexo'                 => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
            'telefono_grabacion'   => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
            'telefono_1'           => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
            'telefono_2'           => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
            'correo'               => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true],
            'id_departamento'      => ['type' => 'INT', 'constraint' => 11, 'null' => true],
            'municipio'            => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'direccion'            => ['type' => 'VARCHAR', 'constraint' => 200, 'null' => true],
            'barrio'               => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'estrato'              => ['type' => 'VARCHAR', 'constraint' => 10, 'null' => true],
            'fecha_agenda'         => ['type' => 'DATE', 'null' => true],
            'franja'               => ['type' => 'VARCHAR', 'constraint' => 5, 'null' => true],
            'cuenta'               => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
            'ot'                   => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
            'regional'             => ['type' => 'VARCHAR', 'constraint' => 10, 'null' => true],
            'tipo_contrato'        => ['type' => 'VARCHAR', 'constraint' => 30, 'null' => true],
            'referido'             => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
            'validacion_identidad' => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
            'estado_venta'         => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
            'observaciones'        => ['type' => 'TEXT', 'null' => true],
            'fecha_instalacion'    => ['type' => 'DATE', 'null' => true],
            'estado_orden'         => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'subestado_orden'      => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'motivo_cancelacion'   => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'observacion_orden'    => ['type' => 'TEXT', 'null' => true],
            'id_campana'           => ['type' => 'INT', 'constraint' => 11, 'null' => true],
            'usuario_actualiza'    => ['type' => 'INT', 'constraint' => 11, 'null' => true],
            'fecha_creacion'       => ['type' => 'DATETIME', 'null' => true],
            'fecha_actualizacion'  => ['type' => 'DATETIME', 'null' => true],
        ]);

        $this->forge->addPrimaryKey('id_venta');
        $this->forge->createTable('ventas_claro');
    }

    public function down()
    {
        $this->forge->dropTable('ventas_claro');
    }
}
