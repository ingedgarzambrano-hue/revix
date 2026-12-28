<?php

namespace App\Controllers;

use App\Models\VentasVodafoneModel;
use App\Models\UsuarioModel;
use App\Models\ProductoModel;
use App\Models\departamentoModel;
use CodeIgniter\I18n\Time;

class VentaVodafone extends BaseController
{

    public function index()
    {
        $misDatos = session()->get();

        $id_agente = $misDatos['user_id'];
        $rol    = $misDatos['user_idrol'];
        $idCampana    = $misDatos['user_idproyecto'];

        //dd($misDatos);

        $usuarioModel = new UsuarioModel();
        $data['agentes'] = $usuarioModel->agente($id_agente, $rol, 2);

        $departamentoModel = new departamentoModel();
        $data['departamento'] = $departamentoModel->findAll();

        $ProductoModel = new ProductoModel();
        $data['productos'] = $ProductoModel->getProductos($idCampana);

        $model = new VentasVodafoneModel();
        $data['ventas_vodafone'] = $model->getVentaAgente($id_agente, $rol, $idCampana);

        $data['page_title'] = "Control de ventas";
        $data['id_rol'] = $rol;
        return view('ventas/venta-vodafone', $data);
    }

    public function guardar()
    {
        try {
            $misDatos = session()->get();
            $id_agente = $misDatos['user_id'];
            $campanaId  = $misDatos['user_idproyecto'];

            $model = new VentasVodafoneModel();
            $fechaVenta = $this->request->getPost('fecha_venta');

            if (!empty($fechaVenta)) {
                $fecha_venta = Time::parse($fechaVenta)->toDateTimeString();
            }


            $data = [
                'fecha_venta'      => $fecha_venta,
                'id_agente'      => $id_agente,
                'tipo_venta'    => $this->request->getPost('tipo_venta'),
                'tipo_cliente'    => $this->request->getPost('tipo_cliente'),
                'razon_social'    => $this->request->getPost('razon_social'),
                'cliente_nombre'    => $this->request->getPost('cliente_nombre'),
                'tipo_documento' => $this->request->getPost('tipo_documento'),
                'fecha_nacimiento' => $this->request->getPost('fecha_nacimiento'),
                'documento_numero'  => $this->request->getPost('documento_numero'),
                'telefono_1'      => $this->request->getPost('telefono_1'),
                'telefono_2'    => $this->request->getPost('telefono_2'),
                'correo'      => $this->request->getPost('email_cliente'),
                'calle'      => $this->request->getPost('calle'),
                'piso_puerta'      => $this->request->getPost('piso_puerta'),
                'codigo_postal'      => $this->request->getPost('cp'),
                'localidad'  => $this->request->getPost('localidad'),
                'provincia'      => $this->request->getPost('provincia'),
                'id_producto'      => $this->request->getPost('producto_id'),
                'linea_fija'    => $this->request->getPost('linea_fija'),
                'iua'  => $this->request->getPost('iua'),
                'tipo_alta_fijo'    => $this->request->getPost('tipo_alta_fijo'),
                'numero_fijo_aportar'      => $this->request->getPost('numero_fijo_aportar'),
                'operador_donante_Fijo'      => $this->request->getPost('operador_donante_Fijo'),
                'television'    => $this->request->getPost('television'),
                'tipo_television'  => $this->request->getPost('tipo_television'),
                'television_adicional'      => $this->request->getPost('television_adicional'),
                'decodificador'      => $this->request->getPost('decodificador'),
                'lineas_moviles'      => $this->request->getPost('lineas_moviles'),
                'num_lineas_moviles'    => $this->request->getPost('num_lineas_moviles'),
                'datos_lineas_moviles'      => $this->request->getPost('detalle_lineas_cadena'),
                'promocion'  =>  trim($this->request->getPost('promocion')),
                'precio_final'      => $this->request->getPost('precio_final'),
                'observacion'  => $this->request->getPost('observaciones'),
                'sexo'      => $this->request->getPost('sexo'),                
                'iban'      => $this->request->getPost('iban_voda'),
                'cuota_mensual' => $this->request->getPost('cuota_mensual'),
                'email_tt'      => $this->request->getPost('email_tt'),
                'paquete_tv'      => $this->request->getPost('paquete_tv'),
                'id_campana'     => $campanaId,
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

            $model = new VentasVodafoneModel();
            $misDatos = session()->get();
            $id_agente = $misDatos['user_id'];
            $id = $this->request->getPost('id_venta');
            $fechaVenta = $this->request->getPost('fecha_venta');

            if (!empty($fechaVenta)) {
                $fecha_venta = Time::parse($fechaVenta)->toDateTimeString();
            }

            $data = [
                'fecha_venta'      => $fecha_venta,
                'id_agente'      => $this->request->getPost('id_agente'),
                'tipo_venta'    => $this->request->getPost('tipo_venta'),
                'tipo_cliente'    => $this->request->getPost('tipo_cliente'),
                'razon_social'    => $this->request->getPost('razon_social'),
                'cliente_nombre'    => $this->request->getPost('cliente_nombre'),
                'tipo_documento' => $this->request->getPost('tipo_documento'),
                'fecha_nacimiento' => $this->request->getPost('fecha_nacimiento'),
                'documento_numero'  => $this->request->getPost('documento_numero'),
                'telefono_1'      => $this->request->getPost('telefono_1'),
                'telefono_2'    => $this->request->getPost('telefono_2'),
                'correo'      => $this->request->getPost('email_cliente'),
                'calle'      => $this->request->getPost('calle'),
                'piso_puerta'      => $this->request->getPost('piso_puerta'),
                'codigo_postal'      => $this->request->getPost('cp'),
                'localidad'  => $this->request->getPost('localidad'),
                'provincia'      => $this->request->getPost('provincia'),
                'id_producto'      => $this->request->getPost('producto_id'),
                'linea_fija'    => $this->request->getPost('linea_fija'),
                'iua'  => $this->request->getPost('iua'),
                'tipo_alta_fijo'    => $this->request->getPost('tipo_alta_fijo'),
                'numero_fijo_aportar'      => $this->request->getPost('numero_fijo_aportar'),
                'operador_donante_Fijo'      => $this->request->getPost('operador_donante_Fijo'),
                'television'    => $this->request->getPost('television'),
                'tipo_television'  => $this->request->getPost('tipo_television'),
                'television_adicional'      => $this->request->getPost('television_adicional'),
                'decodificador'      => $this->request->getPost('decodificador'),
                'lineas_moviles'      => $this->request->getPost('lineas_moviles'),
                'num_lineas_moviles'    => $this->request->getPost('num_lineas_moviles'),
                'datos_lineas_moviles'      => $this->request->getPost('detalle_lineas_cadena'),
                'promocion'  =>  trim($this->request->getPost('promocion')),
                'precio_final'      => $this->request->getPost('precio_final'),
                'observacion'  => $this->request->getPost('observaciones'),
                'sexo'      => $this->request->getPost('sexo'),                
                'iban'      => $this->request->getPost('iban_voda'),
                'cuota_mensual' => $this->request->getPost('cuota_mensual'),
                'email_tt'      => $this->request->getPost('email_tt'),
                'paquete_tv'    => $this->request->getPost('paquete_tv'),
                'fecha_instalacion' => $this->request->getPost('fecha_instalacion'),
                'estado_orden'=> $this->request->getPost('estado_orden'),
                'subestado_orden'=> $this->request->getPost('subestado_orden'),
                'observacion_orden'    => $this->request->getPost('observacion_orden'),
                'motivo_cancelacion'    => $this->request->getPost('motivo_cancelacion'),
                'usuario_actualiza'  => $id_agente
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
        $model = new VentasVodafoneModel();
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
}
