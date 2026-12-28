<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductoModel extends Model
{
  protected $table = 'productos';
  protected $primaryKey = 'id_producto';
  protected $allowedFields = ['id_categoria','id_tipo','nombre', 'precio','detalle', 'comision', 'id_campana', 'activo'];

  public function getProductos($idCampana)
  {
    return $this->db->table('productos')
      ->select('*')
      ->where('activo', 1)
      ->where('id_campana', $idCampana)
      ->get()
      ->getResultArray();
  }

  public function getProductosCampania($id_rol, $idCampana)
  {
    if ($id_rol == 2 || $id_rol == 5 || $id_rol == 6 || $id_rol == 7) {
      return $this->db->table('productos u')
        ->select('u.*, c.nombre as campania, g.nombre as categoria, t.nombre as tipo')
        ->join('campanas c', 'c.id_campana = u.id_campana', 'left')
        ->join('categorias_producto g', 'g.id_categoria = u.id_categoria', 'left')
        ->join('tipos_producto t', 't.id_tipo = u.id_tipo', 'left')
        ->where('u.activo', 1)
        ->where('u.id_campana', $idCampana)
        ->orderBy('id_producto', 'DESC')
        ->get()
        ->getResultArray();
    } else {
      return $this->db->table('productos u')
        ->select('u.*, c.nombre as campania, g.nombre as categoria, t.nombre as tipo')
        ->join('campanas c', 'c.id_campana = u.id_campana', 'left')
        ->join('categorias_producto g', 'g.id_categoria = u.id_categoria', 'left')
        ->join('tipos_producto t', 't.id_tipo = u.id_tipo', 'left')
        ->where('u.id_campana', $idCampana)
        ->orderBy('id_producto', 'DESC')
        ->get()
        ->getResultArray();
    }
  }
}
