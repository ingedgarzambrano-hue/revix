<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\FbAdsInsightsModel;
use App\Models\ProyectoModel;
use App\Models\MetaAccountModel;
use App\Models\CampanaModel;

class Leads extends BaseController
{

    public function index()
    {
        $data = [
            'page_title' => 'Reporte de leads'
        ];
        return view('Reportes/leads', $data);
    }


    public function getLeads()
    {
        $misDatos  = session()->get();
        $idCampana = $misDatos['user_idproyecto'];

        $fechaInicio = $this->request->getPost('fechaInicio');
        $fechaFin = $this->request->getPost('fechaFin');

        $model = new FbAdsInsightsModel();
        $data = $model->getLeads($idCampana, $fechaInicio, $fechaFin);
        //print_r($data2);
        //die();
        return $this->response->setJSON([
            "data" => $data
        ]);
    }

    public function guardar()
    {
        try {
            $misDatos = session()->get();
            $id_agente = $misDatos['user_id'];
            $campanaId  = $misDatos['user_idproyecto'];

            $model = new FbAdsInsightsModel();
            $fechaVenta = $this->request->getPost('dia');

            $fecha_venta = null;
            $data = [
                'fecha_venta'      => $fecha_venta,
                //'id_agente'      => $this->request->getPost('asesor'),
                'id_agente'      => $id_agente,
                'cliente'    => $this->request->getPost('nomCamp'),
                'identificacion'  => $this->request->getPost('constoConv'),
                'sexo'      => $this->request->getPost('clics'),
                'correo'      => $this->request->getPost('frecuencia'),
                'celular_llamada'      => $this->request->getPost('converIniciado'),
                'celular_migrado'    => $this->request->getPost('importe'),
                'id_departamento'  => $this->request->getPost('alcance'),
                'municipio'      => $this->request->getPost('impresiones')
            ];

            if (!$model->insert($data)) {
                throw new \Exception(implode(', ', $model->errors()));
            }

            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'creada correctamente'
            ]);
        } catch (\Throwable $e) {

            log_message('error', $e->getMessage());

            return $this->response->setStatusCode(500)->setJSON([
                'status' => 'error',
                'message' => 'Error al guardar',
                'detail' => ENVIRONMENT === 'development' ? $e->getMessage() : null
            ]);
        }
    }

    public function metaAdsCuentas()
    {
        $model = new MetaAccountModel();

        $campanaModel = new CampanaModel();

        $data = [
            'page_title' => 'Cuentas de meta',
            'cuentas'    => $model->select('meta_accounts.*, campanas.nombre as campana')
                ->join('campanas', 'campanas.id_campana = meta_accounts.id_campana', 'left')
                ->orderBy('meta_accounts.id', 'DESC')
                ->findAll(),
            'campanas'   => $campanaModel->where('activa', 1)->findAll(),
        ];
        return view('configuracion/cuentas_meta', $data);
    }

    public function guardarCuenta()
    {
        try {
            $model = new MetaAccountModel();

            $data = [
                'business_name' => $this->request->getPost('cuentaNegocio'),
                'ad_account_id' => $this->request->getPost('cuentaAdAccountId'),
                'account_name'  => $this->request->getPost('cuentaNombre'),
                'access_token'  => $this->request->getPost('cuentaToken'),
                'id_campana'    => $this->request->getPost('cuentaCampana'),
                'activo'        => $this->request->getPost('cuentaActivo'),
            ];

            if (!$model->insert($data)) {
                throw new \Exception(implode(', ', $model->errors()));
            }

            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Cuenta creada correctamente'
            ]);
        } catch (\Throwable $e) {

            log_message('error', $e->getMessage());

            return $this->response->setStatusCode(500)->setJSON([
                'status' => 'error',
                'message' => 'Error al guardar la cuenta',
                'detail' => ENVIRONMENT === 'development' ? $e->getMessage() : null
            ]);
        }
    }

    public function actualizarCuenta()
    {
        try {
            $model = new MetaAccountModel();
            $id = $this->request->getPost('cuenta_id');

            $data = [
                'business_name' => $this->request->getPost('cuentaNegocio'),
                'ad_account_id' => $this->request->getPost('cuentaAdAccountId'),
                'account_name'  => $this->request->getPost('cuentaNombre'),
                'id_campana'    => $this->request->getPost('cuentaCampana'),
                'activo'        => $this->request->getPost('cuentaActivo'),
            ];

            $token = trim($this->request->getPost('cuentaToken') ?? '');
            if ($token !== '') {
                $data['access_token'] = $token;
            }

            if (!$model->update($id, $data)) {
                throw new \Exception(implode(', ', $model->errors()));
            }

            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Cuenta actualizada correctamente'
            ]);
        } catch (\Throwable $e) {

            log_message('error', $e->getMessage());

            return $this->response->setStatusCode(500)->setJSON([
                'status' => 'error',
                'message' => 'Error al actualizar la cuenta',
                'detail' => ENVIRONMENT === 'development' ? $e->getMessage() : null
            ]);
        }
    }
}
