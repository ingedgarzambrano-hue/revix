<?php

namespace App\Models;

use CodeIgniter\Model;

class MetaProyeccionModel extends Model
{
    protected $table = 'metas_proyeccion';
    protected $primaryKey = 'id_meta_proyeccion';
    protected $allowedFields = ['id_campana', 'valor'];
    protected $useTimestamps = true;

    public function getValor($idCampana, $default = 6)
    {
        $row = $this->where('id_campana', $idCampana)->first();

        return $row ? (float) $row['valor'] : (float) $default;
    }

    public function guardarValor($idCampana, $valor)
    {
        $existente = $this->where('id_campana', $idCampana)->first();

        if ($existente) {
            return $this->update($existente['id_meta_proyeccion'], ['valor' => $valor]);
        }

        return $this->insert([
            'id_campana' => $idCampana,
            'valor' => $valor,
        ]);
    }
}
