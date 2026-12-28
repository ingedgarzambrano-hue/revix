<?php

namespace App\Controllers\Configuracion;

use App\Controllers\BaseController;
use App\Models\RolModel;
use DateTime;

class Rol extends BaseController
{

    public function index()
    {

        $model = new RolModel();
        $data['roles'] = $model->findAll();
        $data['page_title'] = "Gestión de roles";
        //dd($data);

        return view('configuracion/rol', $data);
    }

    public function guardar()
    {
        try {
            $model = new RolModel();
            $fecha = new \DateTime();
            $formato = $fecha->format('Y-m-d H:i:s');

            $data = [
                'nombre'       => $this->request->getPost('rolNombre')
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
            $model = new RolModel();
            $id = $this->request->getPost('rol_id');

            $data = [
                'nombre'       => $this->request->getPost('rolNombre')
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
