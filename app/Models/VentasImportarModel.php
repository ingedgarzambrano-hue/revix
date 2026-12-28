<?php

namespace App\Models;

use CodeIgniter\Model;

class VentasImportarModel extends Model
{

    protected $table = 'ventas_importar_temp ';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'numero_orden',
        'estado_orden',
        'motivo_rechazo',
        'fecha_gestion',
        'anotacion',
        'error_validacion'
    ];

    public function limpiarTabla()
    {
        $this->db->query("TRUNCATE ventas_importar_temp ");
    }

    public function ordenExiste($numeroOrden)
    {
        return $this->db->table('ventas')
            ->where('numero_orden', $numeroOrden)
            ->countAllResults();
    }
}
