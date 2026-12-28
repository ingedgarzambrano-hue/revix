<?php

namespace App\Models;

use CodeIgniter\Model;

class DashboardModel extends Model
{
    protected $table = 'ventas';
    protected $primaryKey = 'id_venta';
    protected $allowedFields = ['id_agente', 'mes', 'ano', 'meta_diaria', 'meta_mensual', 'meta_monto'];

    public function getVentaDia($campanaId, $id_agente, $id_rol)
    {

        $query = $this->db->query("CALL sp_kpi_numero_ventas_dia(?, ?, ?)", [
            $campanaId,
            $id_rol,
            $id_agente
        ]);

        return $query->getResult();
    }

    public function getVentaMes($campanaId, $id_agente, $id_rol)
    {

        $query = $this->db->query("CALL sp_kpi_numero_ventas_mes(?, ?, ?)", [
            $campanaId,
            $id_rol,
            $id_agente
        ]);

        return $query->getResult();
    }


    public function getDiasVendidos($campanaId, $fechaIni, $fechaFin)
    {

        $query = $this->db->query("CALL sp_kpi_dias_vendidos(?, ?, ?)", [
            $campanaId,
            $fechaIni,
            $fechaFin
        ]);

        return $query->getRow();
    }
}
