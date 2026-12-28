<?php

namespace App\Models;

use CodeIgniter\Model;

class VentasClaroProductosModel extends Model
{
    protected $table      = 'ventas_claro_productos';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'id_venta',
        'id_categoria',
        'producto',
        'id_plan',
        'plan',
        'movimiento',
        'cantidad',
        'precio',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'fecha_creacion';
    protected $updatedField  = 'fecha_actualizacion';
}
