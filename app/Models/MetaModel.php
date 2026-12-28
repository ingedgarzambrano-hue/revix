<?php

namespace App\Models;

use CodeIgniter\Model;

class MetaModel extends Model {
  protected $table = 'metas';
  protected $primaryKey = 'id_meta';
  protected $allowedFields = ['id_agente', 'mes', 'ano','meta_diaria','meta_mensual','meta_gross','meta_equipo', 'meta_monto','dias_laborados'];

  public function getMetaUsuario($idCampana, $mes = null, $ano = null)
  {
    $builder = $this->db->table('metas c')
      ->select('c.*, u.nombre as usuario')
      ->join('usuarios u', 'c.id_agente = u.id_usuario', 'inner')
      ->where('u.id_campana', $idCampana);

    if (!empty($mes)) {
      $builder->where('c.mes', $mes);
    }

    if (!empty($ano)) {
      $builder->where('c.ano', $ano);
    }

    return $builder
      ->orderBy('c.id_meta', 'DESC')
      ->get()
      ->getResultArray();
  }

  
    public function getKPImetas($campanaId, $id_agente, $id_rol)
    {
        $query = $this->db->query("CALL sp_kpi_metas(?, ?, ?)", [
            $campanaId,
            $id_rol,
            $id_agente
        ]);

        return $query->getResult();
    }

    public function asignar_meta_global($id, $mes, $ano, $meta_diaria, $meta_mensual, $meta_gross, $meta_equipo, $meta_monto,$meta_dias)
    {
        $session = \Config\Services::session();
        $campanaId  = $session->get('user_idproyecto');

        $query = $this->db->query("CALL sp_asignar_meta_global(?, ?, ?, ?, ?, ?, ?, ?, ?)",[$mes, $ano, $meta_diaria, $meta_mensual, $meta_gross, $meta_equipo, $meta_monto,$meta_dias, $campanaId]);

        return $query->getResult();
    }

}
