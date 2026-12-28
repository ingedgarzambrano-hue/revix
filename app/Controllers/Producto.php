<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\ProductoModel;
use App\Models\CampanaModel;
use App\Models\CategoriaProductoModel;
use App\Models\TipoProductoModel;

class Producto extends BaseController
{

    public function index()
    {
        $misDatos = session()->get();
        $rol    = $misDatos['user_idrol'];
        $idCampana    = $misDatos['user_idproyecto'];

        $campanaModel = new CampanaModel();
        $data['campanas'] = $campanaModel
            ->where('activa', 1)
            ->findAll();

        $model = new ProductoModel();
        $modelCategoria = new CategoriaProductoModel();
        $modelTipo = new TipoProductoModel();
        $data['productos'] = $model->getProductosCampania($rol, $idCampana);
        $data['categorias_producto'] = $modelCategoria->findAll();
        $data['tipos_producto'] = $modelTipo->findAll();
        $data['page_title'] = "Gestión de productos";
        $data['id_rol'] = $rol;
        //dd($data);

        return view('producto', $data);
    }

    public function guardar()
    {
        try {
            $model = new ProductoModel();

            $data = [
                'nombre'      => $this->request->getPost('prodNombre'),
                'id_categoria' => $this->request->getPost('prodCategoria'),
                'id_tipo'     => $this->request->getPost('prodTipo'),
                'precio'      => $this->request->getPost('prodPrecio'),
                'detalle'     => $this->request->getPost('prodDetalle'),
                'comision'    => $this->request->getPost('prodComision'),
                'id_campana'  => $this->request->getPost('prodCampana'),
                'activo'      => $this->request->getPost('prodActivo'),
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

            $model = new ProductoModel();
            $id = $this->request->getPost('prod_id');

            $data = [
                'nombre'      => $this->request->getPost('prodNombre'),
                'precio'      => $this->request->getPost('prodPrecio'),
                'id_categoria' => $this->request->getPost('prodCategoria'),
                'id_tipo'     => $this->request->getPost('prodTipo'),
                'detalle'     => $this->request->getPost('prodDetalle'),
                'comision'    => $this->request->getPost('prodComision'),
                'id_campana'  => $this->request->getPost('prodCampana'),
                'activo'      => $this->request->getPost('prodActivo'),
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

    public function eliminar()
    {
        $model = new ProductoModel();
        $id = $this->request->getPost('id');
        //dd($id);
        if ($model->delete($id)) {
            return $this->response->setJSON(['status' => 'ok']);
        }

        return $this->response->setJSON(['status' => 'error']);
    }

    public function categoria()
    {
        $model = new CategoriaProductoModel();
        $data['categorias_producto'] = $model->findAll();
        $data['page_title'] = "Categoría de productos";
        return view('configuracion/categoria_producto', $data);
    }

    public function producto_categoria()
    {
        $misDatos = session()->get();
        $idCampana    = $misDatos['user_idproyecto'];
        $id = $this->request->getPost('categoria');
        $ProductoModel = new ProductoModel();

        $productos = $ProductoModel
            ->where('id_campana', 3)
            ->where('id_categoria', $id)
            ->where('activo', 1)
            ->orderBy('id_producto', 'DESC')
            ->findAll();

        return $this->response->setJSON($productos);
    }

    public function tipo()
    {
        $model = new TipoProductoModel();
        $data['tipos_producto'] = $model->findAll();
        $data['page_title'] = "Tipos de productos";
        return view('configuracion/tipo_producto', $data);
    }
}
