<?php

namespace App\Controllers\Configuracion;

use App\Controllers\BaseController;
use App\Models\CampanaModel;
use DateTime;

class Campana extends BaseController
{

    public function index()
    {

        $model = new CampanaModel();
        $data['campanas'] = $model->getCampaniaEmpresa();
        //$data['campanas'] = $model->findAll();
        $data['page_title'] = "Gestión de campañas";



        return view('configuracion/campana', $data);
    }

    public function nuevo()
    {
        $data['page_title'] = "Control de campañas";
        return view('configuracion/campana/nuevo', $data);
    }

    public function guardar()
    {
        try {
            $model = new CampanaModel();
            $fecha = new \DateTime();
            $formato = $fecha->format('Y-m-d H:i:s');

            $data = [
                'nombre'       => $this->request->getPost('campanaNombre'),
                'producto'     => $this->request->getPost('campanaProducto'),
                'fecha_inicio' => $this->request->getPost('campanaFechaIni'),
                'fecha_fin'    => $this->request->getPost('campanaFechaFin'),
                'activa'       => $this->request->getPost('campanaActivo'),
                'id_empresa'   => $this->request->getPost('campanaEmpresa'),
            ];

            if (!$model->insert($data)) {
                throw new \Exception(implode(', ', $model->errors()));
            }

            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Producto creado correctamente'
            ]);
        } catch (\Throwable $e) {

            log_message('error', $e->getMessage());

            return $this->response->setStatusCode(500)->setJSON([
                'status' => 'error',
                'message' => 'Error al guardar el producto',
                'detail' => ENVIRONMENT === 'development' ? $e->getMessage() : null
            ]);
        }
    }

    public function actualizar()
    {

        try {
            $model = new CampanaModel();
            $id = $this->request->getPost('camp_id');

            $data = [
                'nombre'       => $this->request->getPost('campanaNombre'),
                'producto'     => $this->request->getPost('campanaProducto'),
                'fecha_inicio' => $this->request->getPost('campanaFechaIni'),
                'fecha_fin'    => $this->request->getPost('campanaFechaFin'),
                'activa'       => $this->request->getPost('campanaActivo'),
                'id_empresa'   => $this->request->getPost('campanaEmpresa'),
            ];

            //dd($data);
            if (!$model->update($id, $data)) {
                throw new \Exception(implode(', ', $model->errors()));
            }

            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Producto actualizado correctamente'
            ]);
        } catch (\Throwable $e) {

            log_message('error', $e->getMessage());

            return $this->response->setStatusCode(500)->setJSON([
                'status' => 'error',
                'message' => 'Error al actualizar el producto',
                'detail' => ENVIRONMENT === 'development' ? $e->getMessage() : null
            ]);
        }
    }
}
