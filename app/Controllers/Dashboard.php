<?php

namespace App\Controllers;

use App\Models\DashboardModel;
use App\Models\VentaModel;
use App\Models\MetaModel;
use App\Models\MetaProyeccionModel;
use App\Models\UsuarioModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $session = \Config\Services::session();
        $id_agente  = $session->get('user_id');
        $rol        = $session->get('user_idrol');
        $campanaId  = $session->get('user_idproyecto');
        helper('currency');

        $data = [
            'page_title' => 'Panel de Control - Ventas'
        ];

        $modelDash = new DashboardModel();
        $modelMeta = new MetaModel();
        $modelVenta = new VentaModel();

        $usuarioModel = new UsuarioModel();
        //$data['usuarios'] = $usuarioModel->findAll();
        $data['agentes'] = $usuarioModel->agente($id_agente, $rol, $campanaId);

        $data['ventasMes'] = $modelDash->getVentaMes($campanaId, $id_agente, $rol);
        $data['metas'] = $modelMeta->getKPImetas($campanaId, $id_agente, $rol);
        $data['ventasDevice'] = $modelVenta->getVentasDevice($campanaId, $id_agente, $rol);
        $data['ventasGross'] = $modelVenta->getVentasGross($campanaId, $id_agente, $rol);
        $data['ventasMonto'] = $modelVenta->getVentasMonto($campanaId, $id_agente, $rol);
        $data['id_rol'] = $rol;
        $data['id_campana'] = $campanaId;

        return view('dashboard', $data);
    }

    public function filtrarGrafica()
    {
        $session = \Config\Services::session();
        $campanaId  = $session->get('user_idproyecto');
        $fechaIni = $this->request->getPost('fechaIni');
        $fechaFin = $this->request->getPost('fechaFin');

        $db = \Config\Database::connect();

        $query = $db->query("CALL sp_kpi_monto_agentes(?, ?, ?, ?)", [$campanaId, 2, $fechaIni, $fechaFin]);

        $resultados = $query->getResultArray();

        return $this->response->setJSON($resultados);
    }

    public function kpiVentasHoy()
    {
        //dd("entro");
        $session = \Config\Services::session();
        $id_agente  = $session->get('user_id');
        $rol        = $session->get('user_idrol');
        $campanaId  = $session->get('user_idproyecto');
        $fechaInicio = $this->request->getPost('fechaInicio');
        $fechaFin = $this->request->getPost('fechaFin');

        $modelVenta = new VentaModel();

        $modelDash = new DashboardModel();
        $modelMeta = new MetaModel();
        $modelVenta = new VentaModel();

        $data['ventasDia'] = $modelDash->getVentaDia($campanaId, $id_agente, $rol);
        $data['diasVendidos'] = $modelDash->getDiasVendidos($campanaId, $fechaInicio, $fechaFin);
        $data['ventasMes'] = $modelDash->getVentaMes($campanaId, $id_agente, $rol);
        $data['metas'] = $modelMeta->getKPImetas($campanaId, $id_agente, $rol);
        $data['ventas'] = $modelVenta->getVentasAgentes($campanaId, $rol, $fechaInicio, $fechaFin);
        $data['ventasDevice'] = $modelVenta->getVentasDevice($campanaId, $id_agente, $rol);
        $data['ventasGross'] = $modelVenta->getVentasGross($campanaId, $id_agente, $rol);
        $data['ventasMonto'] = $modelVenta->getVentasMonto($campanaId, $id_agente, $rol);

        $modelProyeccion = new MetaProyeccionModel();
        $data['metaProyeccion'] = $modelProyeccion->getValor($campanaId);

        return $this->response->setJSON($data);
    }

    public function RankingAgentes()
    {

        $session = \Config\Services::session();
        $id_agente  = $session->get('user_id');
        $rol        = $session->get('user_idrol');
        $campanaId  = $session->get('user_idproyecto');
        $fechaInicio = $this->request->getPost('fechaInicio');
        $fechaFin = $this->request->getPost('fechaFin');
        $modelVenta = new VentaModel();

        $data['ventasGrafica'] = $modelVenta->getDatosGrafica($campanaId, 1, $fechaInicio, $fechaFin);

        return $this->response->setJSON($data);
    }

    public function RankingOrigen()
    {

        $session = \Config\Services::session();
        $id_agente  = $session->get('user_id');
        $rol        = $session->get('user_idrol');
        $campanaId  = $session->get('user_idproyecto');
        $fechaInicio = $this->request->getPost('fechaInicio');
        $fechaFin = $this->request->getPost('fechaFin');
        $id_usuario = $this->request->getPost('id_agente');
        $modelVenta = new VentaModel();

        $data['ventasOrigen'] = $modelVenta->getVentasOrigen($campanaId, $id_agente, $rol, $fechaInicio, $fechaFin);

        if ($rol == 5) {
            $data['ventasOrigen'] = $modelVenta->getVentasOrigen($campanaId, $id_agente, $rol, $fechaInicio, $fechaFin);
        } else {
            $data['ventasOrigen'] = $modelVenta->getVentasOrigen($campanaId, $id_usuario, $rol, $fechaInicio, $fechaFin);
        }

        //print_r($data);
        //die();

        return $this->response->setJSON($data);
    }

    public function RankingDetalle()
    {

        $session = \Config\Services::session();
        $id_agente  = $session->get('user_id');
        $rol        = $session->get('user_idrol');
        $campanaId  = $session->get('user_idproyecto');
        $fechaInicio = $this->request->getPost('fechaInicio');
        $fechaFin = $this->request->getPost('fechaFin');
        $id_usuario = $this->request->getPost('id_agente');
        $modelVenta = new VentaModel();

        if ($rol == 5) {
            $data['ventasTipo'] = $modelVenta->getVentasDetalle($campanaId, $id_agente, $rol, $fechaInicio, $fechaFin);
        } else {
            $data['ventasTipo'] = $modelVenta->getVentasDetalle($campanaId, $id_usuario, $rol, $fechaInicio, $fechaFin);
        }

        return $this->response->setJSON($data);
    }

    public function RankingPlan()
    {

        $session = \Config\Services::session();
        $id_agente  = $session->get('user_id');
        $rol        = $session->get('user_idrol');
        $campanaId  = $session->get('user_idproyecto');
        $fechaInicio = $this->request->getPost('fechaInicio');
        $fechaFin = $this->request->getPost('fechaFin');
        $id_usuario = $this->request->getPost('id_agente');
        $modelVenta = new VentaModel();

        if ($rol == 5) {
            $data['ventasPlan'] = $modelVenta->getVentasPlanes($campanaId, $id_agente, $rol, $fechaInicio, $fechaFin);
        } else {
            $data['ventasPlan'] = $modelVenta->getVentasPlanes($campanaId, $id_usuario, $rol, $fechaInicio, $fechaFin);
        }

        return $this->response->setJSON($data);
    }

    public function RankingEntrega()
    {

        $session = \Config\Services::session();
        $id_agente  = $session->get('user_id');
        $rol        = $session->get('user_idrol');
        $campanaId  = $session->get('user_idproyecto');
        $fechaInicio = $this->request->getPost('fechaInicio');
        $fechaFin = $this->request->getPost('fechaFin');
        $id_usuario = $this->request->getPost('id_agente');
        $modelVenta = new VentaModel();

        $data['ventasEntrega'] = $modelVenta->getEntrega($campanaId, $id_agente, $rol, $fechaInicio, $fechaFin);

        if ($rol == 5) {
            $data['ventasEntrega'] = $modelVenta->getEntrega($campanaId, $id_agente, $rol, $fechaInicio, $fechaFin);
        } else {
            $data['ventasEntrega'] = $modelVenta->getEntrega($campanaId, $id_usuario, $rol, $fechaInicio, $fechaFin);
        }

        return $this->response->setJSON($data);
    }

    public function RankingEstado()
    {

        $session = \Config\Services::session();
        $id_agente  = $session->get('user_id');
        $rol        = $session->get('user_idrol');
        $campanaId  = $session->get('user_idproyecto');
        $fechaInicio = $this->request->getPost('fechaInicio');
        $fechaFin = $this->request->getPost('fechaFin');
        $id_usuario = $this->request->getPost('id_agente');
        $modelVenta = new VentaModel();

        if ($rol == 5) {
            $data['ventasEstado'] = $modelVenta->getEstado($campanaId, $id_agente, $fechaInicio, $fechaFin);
        } else {
            $data['ventasEstado'] = $modelVenta->getEstado($campanaId, $id_usuario, $fechaInicio, $fechaFin);
        }

        return $this->response->setJSON($data);
    }

    public function RankingMotivo()
    {

        $session = \Config\Services::session();
        $id_agente  = $session->get('user_id');
        $rol        = $session->get('user_idrol');
        $campanaId  = $session->get('user_idproyecto');
        $fechaInicio = $this->request->getPost('fechaInicio');
        $fechaFin = $this->request->getPost('fechaFin');
        $id_usuario = $this->request->getPost('id_agente');
        $modelVenta = new VentaModel();

        if ($rol == 5) {
            $data['ventasMotivo'] = $modelVenta->getMotivo($campanaId, $id_agente, $fechaInicio, $fechaFin);
        } else {
            $data['ventasMotivo'] = $modelVenta->getMotivo($campanaId, $id_usuario, $fechaInicio, $fechaFin);
        }

        return $this->response->setJSON($data);
    }

    public function RankingGenero()
    {

        $session = \Config\Services::session();
        $id_agente  = $session->get('user_id');
        $rol        = $session->get('user_idrol');
        $campanaId  = $session->get('user_idproyecto');
        $fechaInicio = $this->request->getPost('fechaInicio');
        $fechaFin = $this->request->getPost('fechaFin');
        $id_usuario = $this->request->getPost('id_agente');
        $modelVenta = new VentaModel();

        if ($rol == 5) {
            $data['ventasGenero'] = $modelVenta->getGenero($campanaId, $id_agente, $fechaInicio, $fechaFin);
        } else {
            $data['ventasGenero'] = $modelVenta->getGenero($campanaId, $id_usuario, $fechaInicio, $fechaFin);
        }

        return $this->response->setJSON($data);
    }

    public function RankingProducto()
    {

        $session = \Config\Services::session();
        $id_agente  = $session->get('user_id');
        $rol        = $session->get('user_idrol');
        $campanaId  = $session->get('user_idproyecto');
        $fechaInicio = $this->request->getPost('fechaInicio');
        $fechaFin = $this->request->getPost('fechaFin');
        $id_usuario = $this->request->getPost('id_agente');
        $categoria = $this->request->getPost('categoria');
        $modelVenta = new VentaModel();

        if ($rol == 5) {
            $data['ventasProducto'] = $modelVenta->getProducto($campanaId, $id_agente, $categoria, $fechaInicio, $fechaFin);
        } else {
            $data['ventasProducto'] = $modelVenta->getProducto($campanaId, $id_usuario, $categoria, $fechaInicio, $fechaFin);
        }

        return $this->response->setJSON($data);
    }

    public function RankingGeografia()
    {

        $session = \Config\Services::session();
        $id_agente  = $session->get('user_id');
        $rol        = $session->get('user_idrol');
        $campanaId  = $session->get('user_idproyecto');
        $fechaInicio = $this->request->getPost('fechaInicio');
        $fechaFin = $this->request->getPost('fechaFin');
        $id_usuario = $this->request->getPost('id_agente');
        $tipo = $this->request->getPost('tipo');
        $modelVenta = new VentaModel();

        if ($rol == 5) {
            $data['ventasGeografia'] = $modelVenta->getGeografia($campanaId, $id_agente, $tipo, $fechaInicio, $fechaFin);
        } else {
            $data['ventasGeografia'] = $modelVenta->getGeografia($campanaId, $id_usuario, $tipo, $fechaInicio, $fechaFin);
        }

        return $this->response->setJSON($data);
    }

    public function ventasPorDia()
    {

        $session = \Config\Services::session();
        $id_agente  = $session->get('user_id');
        $rol        = $session->get('user_idrol');
        $campanaId  = $session->get('user_idproyecto');
        $fechaInicio = $this->request->getPost('fechaInicio');
        $fechaFin = $this->request->getPost('fechaFin');
        $id_usuario = $this->request->getPost('id_agente');
        $modelVenta = new VentaModel();

        if ($rol == 5) {
            $data['ventasPorDia'] = $modelVenta->getVentasPorDia($campanaId, $id_agente,$fechaInicio, $fechaFin);
        } else {
            $data['ventasPorDia'] = $modelVenta->getVentasPorDia($campanaId, $id_usuario, $fechaInicio, $fechaFin);
        }

        return $this->response->setJSON($data);
    }

    public function kpiLeads()
    {
        $session = \Config\Services::session();
        $campanaId  = $session->get('user_idproyecto');
        $fechaIni = $this->request->getPost('fechaInicio');
        $fechaFin = $this->request->getPost('fechaFin');

        $db = \Config\Database::connect();

        $query = $db->query("CALL sp_kpi_spend(?, ?, ?, ?)", [1, $fechaIni, $fechaFin, $campanaId]);
        $leads = $query->getResultArray();
        $query->freeResult();

        $query2 = $db->query("CALL sp_kpi_leads_ventas(?, ?, ?, ?)", [1, $fechaIni, $fechaFin, $campanaId]);
        $ventasLeads = $query2->getResultArray();
        $query2->freeResult();

        while ($db->connID->more_results()) {
            $db->connID->next_result();
        }

        return $this->response->setJSON([
            'leads' => $leads,
            'ventasLeads' => $ventasLeads
        ]);
    }

    public function porcentajeVenta()
    {
        $session = \Config\Services::session();
        $campanaId  = $session->get('user_idproyecto');
        $fechaFin = $this->request->getPost('fechaFin');
        $modelVenta = new VentaModel();

        $data['porcentaje'] = $modelVenta->getPorcentajeVenta($fechaFin, $campanaId);

        return $this->response->setJSON($data);
    }
}
