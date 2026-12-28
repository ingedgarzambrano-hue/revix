<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class ReplaceVentasClaroDocumentos extends Migration
{
    public function up()
    {
        if (!$this->db->fieldExists('archivo_validacion', 'ventas_claro')) {
            $this->forge->addColumn('ventas_claro', [
                'archivo_validacion' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 255,
                    'null'       => true,
                    'after'      => 'archivo_soporte',
                ],
            ]);
        }

        if (!$this->db->fieldExists('archivo_venta_digital', 'ventas_claro')) {
            $this->forge->addColumn('ventas_claro', [
                'archivo_venta_digital' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 255,
                    'null'       => true,
                    'after'      => 'archivo_validacion',
                ],
            ]);
        }

        if ($this->db->tableExists('ventas_claro_documentos')) {
            $this->forge->dropTable('ventas_claro_documentos');
        }
    }

    public function down()
    {
        $this->forge->dropColumn('ventas_claro', ['archivo_validacion', 'archivo_venta_digital']);

        $this->forge->addField([
            'id_documento'    => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'id_venta'        => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'archivo'         => ['type' => 'VARCHAR', 'constraint' => 255],
            'nombre_original' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'usuario_carga'   => ['type' => 'INT', 'constraint' => 11, 'null' => true],
            'fecha_creacion'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id_documento');
        $this->forge->addKey('id_venta');
        $this->forge->addForeignKey('id_venta', 'ventas_claro', 'id_venta', '', 'CASCADE');
        $this->forge->createTable('ventas_claro_documentos');
    }
}
