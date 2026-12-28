<?php

namespace App\Controllers\Configuracion;

use App\Controllers\BaseController;
use App\Models\ProyectoModel;

class Proyecto extends BaseController
{

    public function index()
    {
        $model = new ProyectoModel();
        $data['empresas_clientes'] = $model->findAll();
        $data['page_title'] = "Gestión de proyectos";
        //dd($data);

        return view('configuracion/proyecto', $data);
    }

    public function guardar()
    {
        $model = new ProyectoModel();

        $data = [
            'nombre'   => $this->request->getPost('proNombre'),
            'nit'      => $this->request->getPost('proNit'),
            'activo'   => $this->request->getPost('proActivo')
        ];

        if ($model->insert($data)) {
            return 'ok';
        } else {
            return 'error';
        }
    }

    public function actualizar()
    {

        $model = new ProyectoModel();
        $id = $this->request->getPost('pro_id');

        $data = [
            'nombre'   => $this->request->getPost('proNombre'),
            'nit'      => $this->request->getPost('proNit'),
            'activo'   => $this->request->getPost('proActivo')
        ];

        //dd($data);
        if ($model->update($id, $data)) {
            return 'ok';
        } else {
            return 'Error al actualizar';
        }
    }

    public function eliminar()
    {
        $model = new ProyectoModel();
        $id = $this->request->getPost('pro_id');
        //dd($id);
        if ($model->delete($id)) {
            return $this->response->setJSON(['status' => 'ok']);
        }

        return $this->response->setJSON(['status' => 'error']);
    }
}
