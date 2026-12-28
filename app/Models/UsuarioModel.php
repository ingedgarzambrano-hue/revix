<?php

namespace App\Models;

use CodeIgniter\Model;

class UsuarioModel extends Model
{
  protected $table = 'usuarios';
  protected $primaryKey = 'id_usuario';
  protected $allowedFields = ['usuario', 'nombre', 'correo', 'password', 'id_rol', 'id_campana', 'activo', 'fecha_creacion'];

  public function getUsuariosConCampania($idCampana)
  {
    return $this->db->table('usuarios u')
      ->select('u.*, c.nombre as campania, r.nombre as rol')
      ->join('campanas c', 'c.id_campana = u.id_campana', 'left')
      ->join('roles r', 'r.id_rol = u.id_rol', 'left')
      ->where('u.id_campana', $idCampana)
      ->get()
      ->getResultArray();
  }

  public function obtenerUsuario($valor)
  {
    return $this->db->table('usuarios u')
      ->select('u.*, c.nombre as campania, r.nombre as rol')
      ->join('campanas c', 'c.id_campana = u.id_campana', 'left')
      ->join('roles r', 'r.id_rol = u.id_rol', 'left')
      ->where('correo', $valor)
      ->where('activo', 1)
      ->get()
      ->getRowArray();
  }

  public function agente($id_agente, $rol, $id_campana)
  {
    return $this->db->table('usuarios u')
      ->select('u.*')
      ->where('id_rol', 5)
      ->where('activo', 1)
      ->where('id_campana', $id_campana)
      ->get()
      ->getResultArray();
      //->getRowArray();
  }

}
