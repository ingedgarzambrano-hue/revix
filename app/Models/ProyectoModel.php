<?php

namespace App\Models;

use CodeIgniter\Model;

class ProyectoModel extends Model
{
  protected $table = 'empresas_clientes';
  protected $primaryKey = 'id_empresa';
  protected $allowedFields = ['nombre', 'nit', 'activo', 'fecha_creacion'];

}
