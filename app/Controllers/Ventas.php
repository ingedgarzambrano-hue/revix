<?php

namespace App\Controllers;

use App\Models\VentaModel;
use App\Models\UsuarioModel;
use App\Models\ProductoModel;
use App\Models\VentaEquipoModel;
use App\Models\departamentoModel;
use CodeIgniter\I18n\Time;

class Ventas extends BaseController
{

    public function index()
    {
        $misDatos = session()->get();

        $id_agente = $misDatos['user_id'];
        $rol    = $misDatos['user_idrol'];
        $idCampana    = $misDatos['user_idproyecto'];

        //dd($misDatos);

        $hoy = date('Y-m-d');
        $fechaInicio = $this->request->getGet('fecha_inicio') ?: $hoy;
        $fechaFin    = $this->request->getGet('fecha_fin') ?: $hoy;

        $usuarioModel = new UsuarioModel();
        //$data['usuarios'] = $usuarioModel->findAll();
        $data['agentes'] = $usuarioModel->agente($id_agente, $rol, $idCampana);

        $departamentoModel = new departamentoModel();
        $data['departamento'] = $departamentoModel->findAll();

        $ProductoModel = new ProductoModel();
        $data['productos'] = $ProductoModel->getProductos($idCampana);

        $model = new VentaModel();
        $data['ventas'] = $model->getVentaAgente($id_agente, $rol, $idCampana, $fechaInicio, $fechaFin);

        $data['page_title'] = "Listado de Ventas";
        $data['id_rol'] = $rol;
        $data['fecha_inicio'] = $fechaInicio;
        $data['fecha_fin'] = $fechaFin;
        return view('ventas/ventas', $data);
    }

    public function guardar()
    {
        try {
            $misDatos = session()->get();
            $id_agente = $misDatos['user_id'];
            $campanaId  = $misDatos['user_idproyecto'];

            $model = new VentaModel();
            $fechaExpedicion = $this->request->getPost('expedicion');
            $fechaVenta = $this->request->getPost('fecha_venta');

            $fecha_venta = null;
            if (!empty($fechaVenta)) {
                $fecha_venta = Time::parse($fechaVenta)->toDateTimeString();
            }

            $data = [
                'fecha_venta'      => $fecha_venta,
                //'id_agente'      => $this->request->getPost('asesor'),
                'id_agente'      => $id_agente,
                'tipo_documento'    => $this->request->getPost('tipo_documento'),
                'cliente'    => $this->request->getPost('edit_cliente'),
                'identificacion'  => $this->request->getPost('identificacion'),
                'fecha_expedicion'      => $fechaExpedicion,
                'sexo'      => $this->request->getPost('sexo'),
                'correo'      => $this->request->getPost('correo'),
                'celular_llamada'      => $this->request->getPost('celular_llamada'),
                'celular_migrado'    => $this->request->getPost('celular_portado'),
                'celular_adicional'    => $this->request->getPost('celular_adicional'),
                'id_departamento'  => $this->request->getPost('departamento'),
                'municipio'      => $this->request->getPost('ventaMunicipio'),
                'direccion_envio_sim'      => $this->request->getPost('direccionSIM'),
                'barrio'      => $this->request->getPost('ventaBarrio'),
                'tipo_venta'    => $this->request->getPost('tipo_venta'),
                'nip'  => $this->request->getPost('nip'),
                'fecha_vencimiento'      => $this->request->getPost('fecha_vencimiento'),
                'numero_orden'      => $this->request->getPost('numero_orden'),
                'tipo_plan'      => $this->request->getPost('tipo_plan'),
                'operador_anterior'      => $this->request->getPost('operador_anterior'),
                'modalidad'    => $this->request->getPost('modalidad_portar'),
                'numero_caso'    => $this->request->getPost('numero_caso'),
                'ofrecio_equipo'    => $this->request->getPost('ofrecio_equipo'),
                'resumen_plan'    => $this->request->getPost('resumen_plan'),
                'modelo_celular'  => $this->request->getPost('modelo'),
                'estado_venta'      => $this->request->getPost('estado_venta'),
                'observacion'  => $this->request->getPost('observacion'),
                'referido'      => $this->request->getPost('referido'),
                'tipo_entrega_ekia'      => $this->request->getPost('tipo_entrega_ekia'),
                'fecha_gestion'      => $this->request->getPost('fecha_gestion'),
                'observacion_ekia'    => $this->request->getPost('observacionEkia'),
                'observacion_backoffice'  => $this->request->getPost('observacionBack'),
                //'estado_orden'      => $this->request->getPost('estado_orden'),
                //'resultado_wa'      => $this->request->getPost('resultado_wa'),
                'motivo_wa'      => $this->request->getPost('motivo_wa'),
                'id_campana'     => $campanaId,
                'estado_orden_ekia'    => $this->request->getPost('estado_orden_ekia'),
                'usuario_actualiza'    => $id_agente
            ];

            if (!$model->insert($data)) {
                throw new \Exception(implode(', ', $model->errors()));
            }

            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'venta creada correctamente'
            ]);
        } catch (\Throwable $e) {

            log_message('error', $e->getMessage());

            return $this->response->setStatusCode(500)->setJSON([
                'status' => 'error',
                'message' => 'Error al guardar venta',
                'detail' => ENVIRONMENT === 'development' ? $e->getMessage() : null
            ]);
        }
    }

    public function actualizar()
    {
        try {

            $model = new VentaModel();
            $misDatos = session()->get();
            $id_agente = $misDatos['user_id'];
            $id = $this->request->getPost('id_venta');
            $fechaExpedicion = $this->request->getPost('expedicion');
            $fechaVenta = $this->request->getPost('fecha_venta');

            $fecha_venta = null;
            if (!empty($fechaVenta)) {
                $fecha_venta = Time::parse($fechaVenta)->toDateTimeString();
            }

            $data = [
                'fecha_venta'      => $fecha_venta,
                'id_agente'      => $this->request->getPost('asesor'),
                'cliente'    => $this->request->getPost('edit_cliente'),
                'tipo_documento'    => $this->request->getPost('tipo_documento'),
                'identificacion'  => $this->request->getPost('identificacion'),
                'fecha_expedicion'      => $fechaExpedicion,
                'sexo'      => $this->request->getPost('sexo'),
                'correo'      => $this->request->getPost('correo'),
                'celular_llamada'      => $this->request->getPost('celular_llamada'),
                'celular_migrado'    => $this->request->getPost('celular_portado'),
                'celular_adicional'    => $this->request->getPost('celular_adicional'),
                'id_departamento'  => $this->request->getPost('departamento'),
                'municipio'      => $this->request->getPost('ventaMunicipio'),
                'direccion_envio_sim'      => $this->request->getPost('direccionSIM'),
                'barrio'      => $this->request->getPost('ventaBarrio'),
                'tipo_venta'    => $this->request->getPost('tipo_venta'),
                'nip'  => $this->request->getPost('nip'),
                'fecha_vencimiento'      => $this->request->getPost('fecha_vencimiento'),
                'numero_orden'      => $this->request->getPost('numero_orden'),
                'tipo_plan'      => $this->request->getPost('tipo_plan'),
                'operador_anterior'      => $this->request->getPost('operador_anterior'),
                'modalidad'    => $this->request->getPost('modalidad_portar'),
                'numero_caso'    => $this->request->getPost('numero_caso'),
                'ofrecio_equipo'    => $this->request->getPost('ofrecio_equipo'),
                'resumen_plan'    => $this->request->getPost('resumen_plan'),
                'modelo_celular'  => $this->request->getPost('modelo'),
                'estado_venta'      => $this->request->getPost('estado_venta'),
                'observacion'  => $this->request->getPost('observacion'),
                'referido'      => $this->request->getPost('referido'),
                'tipo_entrega_ekia'      => $this->request->getPost('tipo_entrega_ekia'),
                'fecha_gestion'      => $this->request->getPost('fecha_gestion'),
                'observacion_ekia'    => $this->request->getPost('observacionEkia'),
                'observacion_backoffice'  => $this->request->getPost('observacionBack'),
                //'estado_orden'      => $this->request->getPost('estado_orden'),
                //'resultado_wa'      => $this->request->getPost('resultado_wa'),
                'motivo_wa'      => $this->request->getPost('motivo_wa'),
                'estado_orden_ekia'    => $this->request->getPost('estado_orden_ekia'),
                'usuario_actualiza'    => $id_agente
            ];

            //dd($data);

            if (!$model->update($id, $data)) {
                throw new \Exception(implode(', ', $model->errors()));
            }

            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Venta actualizado correctamente'
            ]);
        } catch (\Throwable $e) {

            log_message('error', $e->getMessage());

            return $this->response->setStatusCode(500)->setJSON([
                'status' => 'error',
                'message' => 'Error al actualizar venta',
                'detail' => ENVIRONMENT === 'development' ? $e->getMessage() : null
            ]);
        }
    }

    public function eliminar()
    {
        $model = new VentaModel();
        $id = $this->request->getPost('id');
        //dd($id);
        if ($model->delete($id)) {
            return $this->response->setJSON(['status' => 'ok']);
        }

        return $this->response->setJSON(['status' => 'error']);
    }

    public function equipo()
    {
        $misDatos = session()->get();

        $id_agente = $misDatos['user_id'];
        $rol    = $misDatos['user_idrol'];
        $idCampana    = $misDatos['user_idproyecto'];

        $usuarioModel = new UsuarioModel();
        $data['usuarios'] = $usuarioModel->findAll();

        $departamentoModel = new departamentoModel();
        $data['departamento'] = $departamentoModel->findAll();

        $model = new VentaEquipoModel();
        $data['venta_equipos'] = $model->getVentaEquipoAgente($id_agente, $rol, $idCampana);
        $data['page_title'] = "Control de ventas de equipo";
        $data['id_rol'] = $rol;
        return view('ventas/ventas-equipo', $data);
    }

    public function guardar_equipo()
    {
        try {
            $misDatos = session()->get();
            $id_agente = $misDatos['user_id'];
            $campanaId  = $misDatos['user_idproyecto'];
            $fechaVenta = $this->request->getPost('fecha_venta');

            $fecha_venta = null;
            if (!empty($fechaVenta)) {
                $fecha_venta = Time::parse($fechaVenta)->toDateTimeString();
            }

            $model = new VentaEquipoModel();

            $data = [
                'fecha_venta'      => $fecha_venta,
                'id_agente'      => $id_agente,
                'cliente'    => $this->request->getPost('cliente'),
                'identificacion'  => $this->request->getPost('identificacion'),
                'cuenta_cedula'      => $this->request->getPost('cuenta_cedula'),
                'correo'      => $this->request->getPost('correo'),
                'celular_llamada'      => $this->request->getPost('celular_llamada'),
                'celular_whatsapp'    => $this->request->getPost('celular_chat'),
                'id_departamento'  => $this->request->getPost('departamento'),
                'municipio'      => $this->request->getPost('municipio'),
                'direccion_envio_sim'      => $this->request->getPost('direccionSIM'),
                'barrio'      => $this->request->getPost('barrio'),
                'equipo'    => $this->request->getPost('equipo'),
                'codigo'  => $this->request->getPost('codigo'),
                'numero_orden'      => $this->request->getPost('numero_orden'),
                'financiado'      => $this->request->getPost('financiado'),
                'cuota_inicial'      => $this->request->getPost('cuota_inicial'),
                'quincena'    => $this->request->getPost('quincena'),
                'reporte_riesgo'  => $this->request->getPost('reporte_riesgo'),
                'internet'      => $this->request->getPost('internet'),
                'observacion'  => $this->request->getPost('observacion'),
                'resultado'      => $this->request->getPost('resultado'),
                'id_campana'     => $campanaId,
                'usuario_actualiza' => $id_agente,
            ];

            if (!$model->insert($data)) {
                throw new \Exception(implode(', ', $model->errors()));
            }

            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'venta creada correctamente'
            ]);
        } catch (\Throwable $e) {

            log_message('error', $e->getMessage());

            return $this->response->setStatusCode(500)->setJSON([
                'status' => 'error',
                'message' => 'Error al guardar venta equipo',
                'detail' => ENVIRONMENT === 'development' ? $e->getMessage() : null
            ]);
        }
    }

    public function actualizar_equipo()
    {

        try {
            $misDatos = session()->get();
            $id_agente = $misDatos['user_id'];
            
            $model = new VentaEquipoModel();
            $id = $this->request->getPost('id_venta_equipo');
            $fechaVenta = $this->request->getPost('fecha_venta');

            $fecha_venta = null;
            if (!empty($fechaVenta)) {
                $fecha_venta = Time::parse($fechaVenta)->toDateTimeString();
            }

            $data = [
                'fecha_venta'      => $fecha_venta,
                'id_agente'      => $this->request->getPost('asesor'),
                'cliente'    => $this->request->getPost('cliente'),
                'identificacion'  => $this->request->getPost('identificacion'),
                'cuenta_cedula'      => $this->request->getPost('cuenta_cedula'),
                'correo'      => $this->request->getPost('correo'),
                'celular_llamada'      => $this->request->getPost('celular_llamada'),
                'celular_whatsapp'    => $this->request->getPost('celular_chat'),
                'id_departamento'  => $this->request->getPost('departamento'),
                'municipio'      => $this->request->getPost('municipio'),
                'direccion_envio_sim'      => $this->request->getPost('direccionSIM'),
                'barrio'      => $this->request->getPost('barrio'),
                'equipo'    => $this->request->getPost('equipo'),
                'codigo'  => $this->request->getPost('codigo'),
                'numero_orden'      => $this->request->getPost('numero_orden'),
                'financiado'      => $this->request->getPost('financiado'),
                'cuota_inicial'      => $this->request->getPost('cuota_inicial'),
                'quincena'    => $this->request->getPost('quincena'),
                'reporte_riesgo'  => $this->request->getPost('reporte_riesgo'),
                'internet'      => $this->request->getPost('internet'),
                'observacion'  => $this->request->getPost('observacion'),
                'resultado'      => $this->request->getPost('resultado'),
                'usuario_actualiza' => $id_agente,
            ];

            //dd($data);     

            if (!$model->update($id, $data)) {
                throw new \Exception(implode(', ', $model->errors()));
            }

            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Venta actualizado correctamente'
            ]);
        } catch (\Throwable $e) {

            log_message('error', $e->getMessage());

            return $this->response->setStatusCode(500)->setJSON([
                'status' => 'error',
                'message' => 'Error al actualizar venta de equipo',
                'detail' => ENVIRONMENT === 'development' ? $e->getMessage() : null
            ]);
        }
    }

    public function eliminar_equipo()
    {
        $model = new VentaEquipoModel();
        $id = $this->request->getPost('id');
        //dd($id);
        if ($model->delete($id)) {
            return $this->response->setJSON(['status' => 'ok']);
        }

        return $this->response->setJSON(['status' => 'error']);
    }

    public function getProductos()
    {
        $misDatos = session()->get();
        $id_agente = $misDatos['user_id'];
        $campanaId  = $misDatos['user_idproyecto'];

        $productoId = $this->request->getPost('producto_id');
        $ProductoModel = new ProductoModel();

        if ($productoId == 0) {
            $productos = $ProductoModel
                ->where('id_campana', $campanaId)
                ->where('activo', 1)
                ->orderBy('id_producto', 'DESC')
                ->findAll();
        } else {
            $productos = $ProductoModel
                ->where('id_campana', $campanaId)
                ->where('activo', 1)
                ->orWhere('id_producto', $productoId)
                ->orderBy('id_producto', 'DESC')
                ->findAll();
        }

        return $this->response->setJSON($productos);
    }

    public function buscarVenta()
    {
        $termino = trim((string) $this->request->getPost('termino'));

        if ($termino === '') {
            return $this->response->setJSON([]);
        }

        $model = new VentaModel();
        return $this->response->setJSON($model->buscarVenta($termino));
    }
}
