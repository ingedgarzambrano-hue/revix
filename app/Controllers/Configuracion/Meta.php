<?php

namespace App\Controllers\Configuracion;

use App\Controllers\BaseController;
use App\Models\MetaModel;
use App\Models\MetaProyeccionModel;
use App\Models\UsuarioModel;

class Meta extends BaseController
{

    public function index()
    {
        $session = \Config\Services::session();
        $campanaId  = $session->get('user_idproyecto');

        $usuarioModel = new UsuarioModel();
        $data['usuarios'] = $usuarioModel
            ->where(['id_rol' => 5, 'activo' => 1])
            ->where('id_campana', $campanaId)
            ->findAll();

        $filtroMes = $this->request->getGet('mes');
        $filtroAno = $this->request->getGet('ano');

        $model = new MetaModel();
        $data['metas'] = $model->getMetaUsuario($campanaId, $filtroMes, $filtroAno);
        $data['page_title'] = "Gestión de metas";
        $data['filtroMes'] = $filtroMes;
        $data['filtroAno'] = $filtroAno;

        $modelProyeccion = new MetaProyeccionModel();
        $data['metaProyeccion'] = $modelProyeccion->getValor($campanaId);
        //dd($data);

        return view('configuracion/meta', $data);
    }

    public function guardarProyeccion()
    {
        try {
            $session = \Config\Services::session();
            $campanaId = $session->get('user_idproyecto');

            $valor = $this->request->getPost('valorProyeccion');

            if (!is_numeric($valor) || $valor <= 0) {
                throw new \Exception('El valor de la meta proyección debe ser un número mayor a 0');
            }

            $model = new MetaProyeccionModel();
            $model->guardarValor($campanaId, $valor);

            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Meta proyección guardada correctamente'
            ]);
        } catch (\Throwable $e) {

            log_message('error', $e->getMessage());

            return $this->response->setStatusCode(500)->setJSON([
                'status' => 'error',
                'message' => 'Error al guardar la meta proyección',
                'detail' => ENVIRONMENT === 'development' ? $e->getMessage() : $e->getMessage()
            ]);
        }
    }

    public function guardar()
    {
        try {
            $model = new MetaModel();
            $id            = $this->request->getPost('metaNombre');
            $mes           = $this->request->getPost('metaMes');
            $ano           = $this->request->getPost('metaAno');
            $meta_diaria   = $this->request->getPost('metaDia');
            $meta_mensual  = $this->request->getPost('metaMensual');
            $meta_gross    = $this->request->getPost('metaGross');
            $meta_equipo   = $this->request->getPost('metaEquipo');
            $meta_monto    = $this->request->getPost('metaMonto');
            $meta_dias     = $this->request->getPost('metaDias');

            if ($id == 0) {
                $data['metas'] = $model->asignar_meta_global($id, $mes, $ano, $meta_diaria, $meta_mensual, $meta_gross, $meta_equipo, $meta_monto, $meta_dias);
            } else {

                $data = [
                    'id_agente'      => $id,
                    'mes'            => $mes,
                    'ano'            => $ano,
                    'meta_diaria'    => $meta_diaria,
                    'meta_mensual'   => $meta_mensual,
                    'meta_gross'     => $meta_gross,
                    'meta_equipo'    => $meta_equipo,
                    'meta_monto'     => $meta_monto,
                    'dias_laborados' => $meta_dias
                ];


                if (!$model->insert($data)) {
                    throw new \Exception(implode(', ', $model->errors()));
                }
            }

            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Meta creada correctamente'
            ]);
        } catch (\Throwable $e) {

            log_message('error', $e->getMessage());

            return $this->response->setStatusCode(500)->setJSON([
                'status' => 'error',
                'message' => 'Error al guardar la meta',
                'detail' => ENVIRONMENT === 'development' ? $e->getMessage() : null
            ]);
        }
    }

    public function actualizar()
    {
        try {

            $model = new MetaModel();
            $id = $this->request->getPost('meta_id');

            $data = [
                'id_agente'     => $this->request->getPost('metaNombre'),
                'mes'           => $this->request->getPost('metaMes'),
                'ano'           => $this->request->getPost('metaAno'),
                'meta_diaria'   => $this->request->getPost('metaDia'),
                'meta_mensual'  => $this->request->getPost('metaMensual'),
                'meta_gross'    => $this->request->getPost('metaGross'),
                'meta_equipo'   => $this->request->getPost('metaEquipo'),
                'meta_monto'    => $this->request->getPost('metaMonto'),
            ];

            //dd($data);
            if (!$model->update($id, $data)) {
                throw new \Exception(implode(', ', $model->errors()));
            }

            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Meta actualizada correctamente'
            ]);
        } catch (\Throwable $e) {

            log_message('error', $e->getMessage());

            return $this->response->setStatusCode(500)->setJSON([
                'status' => 'error',
                'message' => 'Error al actualizar la meta',
                'detail' => ENVIRONMENT === 'development' ? $e->getMessage() : null
            ]);
        }
    }
}
