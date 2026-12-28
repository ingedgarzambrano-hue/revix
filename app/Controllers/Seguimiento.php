<?php

namespace App\Controllers;

use App\Models\DashboardModel;
use App\Models\VentaModel;
use App\Models\MetaModel;

class Seguimiento extends BaseController
{
    public function index()
    {
        $session = \Config\Services::session();
        $id_agente  = $session->get('user_id');
        $rol        = $session->get('user_idrol');
        $campanaId  = $session->get('user_idproyecto');

        $data = [
            'page_title' => 'Panel de Control - Ventas'
        ];

        $modelDash = new DashboardModel();
        $modelMeta = new MetaModel();
        $modelVenta = new VentaModel();

        $data['ventasDia'] = $modelDash->getVentaDia($campanaId, $id_agente, $rol);
        $data['ventasMes'] = $modelDash->getVentaMes($campanaId, $id_agente, $rol);
        $data['metas'] = $modelMeta->getKPImetas($campanaId, $id_agente, $rol);
        $data['ventas'] = $modelVenta->getVentaAgentesDia($campanaId, $id_agente, $rol);
        $data['ventasTipo'] = $modelVenta->getVentasDetalle($campanaId, $id_agente, $rol);
        $data['ventasPlan'] = $modelVenta->getVentasPlanes($campanaId, $id_agente, $rol);
        $data['ventasDevice'] = $modelVenta->getVentasDevice($campanaId, $id_agente, $rol);
        $data['ventasGross'] = $modelVenta->getVentasGross($campanaId, $id_agente, $rol);
        
        return view('seguimiento', $data);
    }
}
