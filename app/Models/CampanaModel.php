<?php

namespace App\Models;

use CodeIgniter\Model;

class CampanaModel extends Model
{
    protected $table = 'campanas';
    protected $primaryKey = 'id_campana';
    protected $allowedFields = ['nombre', 'producto', 'fecha_inicio', 'fecha_fin', 'activa', 'id_empresa'];

    public function getCampaniaEmpresa()
    {
        return $this->db->table('campanas c')
            ->select('c.*, e.nombre as empresa')
            ->join('empresas_clientes e', 'e.id_empresa = c.id_empresa', 'left')
            ->get()
            ->getResultArray();
    }
}
