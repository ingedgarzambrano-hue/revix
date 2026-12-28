<?php

namespace App\Models;

use CodeIgniter\Model;

class departamentoModel extends Model
{
  protected $table = 'departamento';
  protected $primaryKey = 'id_departamento';
  protected $allowedFields = ['departamento','regional'];

}
