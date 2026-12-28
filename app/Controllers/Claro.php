<?php

namespace App\Controllers;

use App\Models\VentasClaroModel;
use App\Models\VentasClaroProductosModel;
use App\Models\UsuarioModel;
use App\Models\departamentoModel;
use App\Models\CategoriaProductoModel;
use CodeIgniter\HTTP\Files\UploadedFile;
use CodeIgniter\I18n\Time;

class Claro extends BaseController
{
    private const ARCHIVOS_DIR = WRITEPATH . 'ventas_claro/';
    private const ARCHIVO_MAX_KB = 5120;

    // Backoffice (7), Admin (1) y Coordinador (8): únicos roles que pueden borrar
    // un archivo de venta (ATDP, validación de identidad, venta digital) sin reemplazarlo.
    private const ROLES_BORRAN_ARCHIVOS = [1, 7, 8];

    public function index()
    {
        $misDatos  = session()->get();
        $id_agente = $misDatos['user_id'];
        $rol       = $misDatos['user_idrol'];
        $idCampana = $misDatos['user_idproyecto'];

        $hoy = date('Y-m-d');
        $fechaInicio = $this->request->getGet('fecha_inicio') ?: $hoy;
        $fechaFin    = $this->request->getGet('fecha_fin') ?: $hoy;

        $usuarioModel = new UsuarioModel();
        $data['agentes'] = $usuarioModel->agente($id_agente, $rol, $idCampana);

        $departamentoModel = new departamentoModel();
        $data['departamento'] = $departamentoModel->findAll();

        $modelCategoria = new CategoriaProductoModel();
        $data['categorias_producto'] = $modelCategoria->findAll();

        $model = new VentasClaroModel();
        $data['ventas_claro'] = $model->getVentaAgente($id_agente, $rol, $idCampana, $fechaInicio, $fechaFin);

        $data['page_title'] = "Ventas Claro";
        $data['id_rol'] = $rol;
        $data['fecha_inicio'] = $fechaInicio;
        $data['fecha_fin'] = $fechaFin;
        return view('ventas/ventas-claro', $data);
    }

    public function guardar()
    {
        $db = \Config\Database::connect();
        $db->transStart();

        $idVenta = null;

        try {
            $misDatos  = session()->get();
            $id_agente = $misDatos['user_id'];
            $campanaId = $misDatos['user_idproyecto'];

            $model      = new VentasClaroModel();
            $fechaVenta = $this->request->getPost('fecha_venta');

            $fecha_venta = null;
            if (!empty($fechaVenta)) {
                $fecha_venta = Time::parse($fechaVenta)->toDateTimeString();
            }

            $data = [
                'fecha_venta'          => $fecha_venta,
                'id_agente'            => $this->request->getPost('id_agente') ?: $id_agente,
                'tipo_venta'           => $this->request->getPost('tipo_venta'),
                'tipo_cliente'         => $this->request->getPost('tipo_cliente'),
                'cliente_nombre'       => $this->request->getPost('cliente_nombre'),
                'tipo_documento'       => $this->request->getPost('tipo_documento'),
                'fecha_nacimiento'     => $this->request->getPost('fecha_nacimiento') ?: null,
                'documento_numero'     => $this->request->getPost('documento_numero'),
                'sexo'                 => $this->request->getPost('sexo'),
                'telefono_grabacion'   => $this->request->getPost('telefono_grabacion'),
                'telefono_1'           => $this->request->getPost('telefono_1'),
                'telefono_2'           => $this->request->getPost('telefono_2'),
                'correo'               => $this->request->getPost('email_cliente'),
                'id_departamento'      => $this->request->getPost('departamento') ?: null,
                'municipio'            => $this->request->getPost('ventaMunicipio'),
                'direccion'            => $this->request->getPost('direccionClaro'),
                'barrio'               => $this->request->getPost('ventaBarrio'),
                'estrato'              => $this->request->getPost('estrato'),
                'tipo_paquete'         => $this->request->getPost('tipo_paquete'),
                'total_producto'       => $this->parsePrecioPaquete($this->request->getPost('precio_paquete')),
                'fecha_agenda'         => $this->request->getPost('fecha_agenda') ?: null,
                'franja'               => $this->request->getPost('franja'),
                'cuenta'               => $this->request->getPost('cuenta'),
                'ot'                   => $this->request->getPost('ot'),
                'regional'             => $this->request->getPost('regional'),
                'tipo_contrato'        => $this->request->getPost('decodificador'),
                'referido'             => $this->request->getPost('referido'),
                'validacion_identidad' => $this->request->getPost('validacion_identidad'),
                'estado_venta'         => $this->request->getPost('estado_venta'),
                'observaciones'        => $this->request->getPost('observaciones'),
                'fecha_instalacion'    => $this->request->getPost('fecha_instalacion') ?: null,
                'estado_orden'         => $this->request->getPost('estado_orden'),
                'subestado_orden'      => $this->request->getPost('subestado_orden'),
                'motivo_cancelacion'   => $this->request->getPost('motivo_cancelacion'),
                'observacion_orden'    => $this->request->getPost('observacion_orden'),
                'id_campana'           => $campanaId,
                'usuario_actualiza'    => $id_agente,
            ];

            if (!$model->insert($data)) {
                throw new \Exception(implode(', ', $model->errors()));
            }

            $idVenta = $model->getInsertID();
            $this->guardarProductos($idVenta);

            // Los archivos solo pueden guardarse en su carpeta una vez existe el id de la venta.
            $archivosData = [];
            foreach ($this->camposArchivo() as $campo => $conf) {
                $nuevo = $this->procesarArchivoVenta($this->request->getFile($campo), $idVenta, $conf['mimes']);
                if ($nuevo !== null) {
                    $archivosData[$campo] = $nuevo;
                }
            }
            if (!empty($archivosData)) {
                $model->update($idVenta, $archivosData);
            }

            $db->transComplete();

            if ($db->transStatus() === false) {
                throw new \Exception('Error en la transacción al guardar');
            }

            return $this->response->setJSON([
                'status'  => 'success',
                'message' => 'Venta creada correctamente',
            ]);
        } catch (\Throwable $e) {
            $db->transRollback();
            if ($idVenta !== null) {
                $this->eliminarCarpetaVenta((int) $idVenta);
            }
            log_message('error', $e->getMessage());
            return $this->response->setStatusCode(500)->setJSON([
                'status'  => 'error',
                'message' => 'Error al guardar venta',
                'detail'  => ENVIRONMENT === 'development' ? $e->getMessage() : null,
            ]);
        }
    }

    public function actualizar()
    {
        $db = \Config\Database::connect();
        $db->transStart();

        $archivosNuevos     = [];
        $archivosAEliminar  = [];

        try {
            $model      = new VentasClaroModel();
            $misDatos   = session()->get();
            $id_agente  = $misDatos['user_id'];
            $rolUsuario = (int) ($misDatos['user_idrol'] ?? 0);
            $id         = (int) $this->request->getPost('id_venta');
            $ventaActual = $model->find($id);
            $fechaVenta = $this->request->getPost('fecha_venta');

            $fecha_venta = null;
            if (!empty($fechaVenta)) {
                $fecha_venta = Time::parse($fechaVenta)->toDateTimeString();
            }

            $data = [
                'fecha_venta'          => $fecha_venta,
                'id_agente'            => $this->request->getPost('id_agente') ?: $id_agente,
                'tipo_venta'           => $this->request->getPost('tipo_venta'),
                'tipo_cliente'         => $this->request->getPost('tipo_cliente'),
                'cliente_nombre'       => $this->request->getPost('cliente_nombre'),
                'tipo_documento'       => $this->request->getPost('tipo_documento'),
                'fecha_nacimiento'     => $this->request->getPost('fecha_nacimiento') ?: null,
                'documento_numero'     => $this->request->getPost('documento_numero'),
                'sexo'                 => $this->request->getPost('sexo'),
                'telefono_grabacion'   => $this->request->getPost('telefono_grabacion'),
                'telefono_1'           => $this->request->getPost('telefono_1'),
                'telefono_2'           => $this->request->getPost('telefono_2'),
                'correo'               => $this->request->getPost('email_cliente'),
                'id_departamento'      => $this->request->getPost('departamento') ?: null,
                'municipio'            => $this->request->getPost('ventaMunicipio'),
                'direccion'            => $this->request->getPost('direccionClaro'),
                'barrio'               => $this->request->getPost('ventaBarrio'),
                'estrato'              => $this->request->getPost('estrato'),
                'tipo_paquete'         => $this->request->getPost('tipo_paquete'),
                'total_producto'       => $this->parsePrecioPaquete($this->request->getPost('precio_paquete')),
                'fecha_agenda'         => $this->request->getPost('fecha_agenda') ?: null,
                'franja'               => $this->request->getPost('franja'),
                'cuenta'               => $this->request->getPost('cuenta'),
                'ot'                   => $this->request->getPost('ot'),
                'regional'             => $this->request->getPost('regional'),
                'tipo_contrato'        => $this->request->getPost('decodificador'),
                'referido'             => $this->request->getPost('referido'),
                'validacion_identidad' => $this->request->getPost('validacion_identidad'),
                'estado_venta'         => $this->request->getPost('estado_venta'),
                'observaciones'        => $this->request->getPost('observaciones'),
                'fecha_instalacion'    => $this->request->getPost('fecha_instalacion') ?: null,
                'estado_orden'         => $this->request->getPost('estado_orden'),
                'subestado_orden'      => $this->request->getPost('subestado_orden'),
                'motivo_cancelacion'   => $this->request->getPost('motivo_cancelacion'),
                'observacion_orden'    => $this->request->getPost('observacion_orden'),
                'usuario_actualiza'    => $id_agente,
            ];

            $puedeBorrarArchivos = in_array($rolUsuario, self::ROLES_BORRAN_ARCHIVOS, true);

            foreach ($this->camposArchivo() as $campo => $conf) {
                $file           = $this->request->getFile($campo);
                $valorActual    = $ventaActual[$campo] ?? null;
                $solicitaBorrar = $puedeBorrarArchivos && $this->request->getPost($conf['eliminar_flag']);

                if ($file !== null && $file->isValid() && $file->getSize() > 0) {
                    $nuevo = $this->procesarArchivoVenta($file, $id, $conf['mimes']);
                    if ($nuevo !== null) {
                        $data[$campo]         = $nuevo;
                        $archivosNuevos[$campo] = $nuevo;
                        if (!empty($valorActual)) {
                            $archivosAEliminar[] = ['campo' => $campo, 'nombre' => $valorActual];
                        }
                    }
                } elseif (!empty($solicitaBorrar)) {
                    $data[$campo] = null;
                    if (!empty($valorActual)) {
                        $archivosAEliminar[] = ['campo' => $campo, 'nombre' => $valorActual];
                    }
                }
            }

            if (!$model->update($id, $data)) {
                throw new \Exception(implode(', ', $model->errors()));
            }

            // Replace products: delete existing then re-insert
            $modelProductos = new VentasClaroProductosModel();
            $modelProductos->where('id_venta', $id)->delete();
            $this->guardarProductos($id);

            $db->transComplete();

            if ($db->transStatus() === false) {
                throw new \Exception('Error en la transacción al actualizar');
            }

            foreach ($archivosAEliminar as $doc) {
                $this->eliminarArchivoVenta($id, $doc['nombre']);
            }

            return $this->response->setJSON([
                'status'  => 'success',
                'message' => 'Venta actualizada correctamente',
            ]);
        } catch (\Throwable $e) {
            $db->transRollback();
            foreach ($archivosNuevos as $campo => $nombre) {
                $this->eliminarArchivoVenta($id ?? 0, $nombre);
            }
            log_message('error', $e->getMessage());
            return $this->response->setStatusCode(500)->setJSON([
                'status'  => 'error',
                'message' => 'Error al actualizar venta',
                'detail'  => ENVIRONMENT === 'development' ? $e->getMessage() : null,
            ]);
        }
    }

    public function eliminar()
    {
        $model = new VentasClaroModel();
        $id    = (int) $this->request->getPost('id');
        $venta = $model->find($id);

        if ($model->delete($id)) {
            if ($venta) {
                foreach (array_keys($this->camposArchivo()) as $campo) {
                    if (!empty($venta[$campo])) {
                        $this->eliminarArchivoVenta($id, $venta[$campo]);
                    }
                }
            }
            $this->eliminarCarpetaVenta($id);
            return $this->response->setJSON(['status' => 'ok']);
        }
        return $this->response->setJSON(['status' => 'error']);
    }

    public function getProductosVenta()
    {
        $id_venta = $this->request->getPost('id_venta');
        $model    = new VentasClaroProductosModel();
        $data     = $model->where('id_venta', $id_venta)->findAll();
        return $this->response->setJSON($data);
    }

    public function descargarArchivo($id)
    {
        return $this->servirArchivoVenta((int) $id, 'archivo_soporte', 'ATDP');
    }

    public function descargarArchivoValidacion($id)
    {
        return $this->servirArchivoVenta((int) $id, 'archivo_validacion', 'Validacion');
    }

    public function descargarArchivoVentaDigital($id)
    {
        return $this->servirArchivoVenta((int) $id, 'archivo_venta_digital', 'VentaDigital');
    }

    /**
     * Configuración de los 3 campos de archivo que maneja una venta: nombre del
     * campo/columna, mimes permitidos y el nombre del flag de borrado enviado por el form.
     */
    private function camposArchivo(): array
    {
        $mimesGenerico = ['image/jpeg', 'image/png', 'application/pdf'];

        return [
            'archivo_soporte' => [
                'mimes'         => ['image/jpeg', 'application/pdf'],
                'eliminar_flag' => 'eliminar_archivo_soporte',
            ],
            'archivo_validacion' => [
                'mimes'         => $mimesGenerico,
                'eliminar_flag' => 'eliminar_archivo_validacion',
            ],
            'archivo_venta_digital' => [
                'mimes'         => $mimesGenerico,
                'eliminar_flag' => 'eliminar_archivo_venta_digital',
            ],
        ];
    }

    private function carpetaVenta(int $idVenta): string
    {
        return self::ARCHIVOS_DIR . $idVenta . '/';
    }

    /**
     * Valida y mueve un archivo subido a la carpeta propia de la venta.
     * Devuelve el nombre de archivo generado, o null si no se subió ninguno.
     */
    private function procesarArchivoVenta(?UploadedFile $file, int $idVenta, array $mimes): ?string
    {
        if ($file === null || !$file->isValid()) {
            return null;
        }

        if (!in_array($file->getMimeType(), $mimes, true)) {
            throw new \Exception('Tipo de archivo no permitido.');
        }

        if ($file->getSize() > self::ARCHIVO_MAX_KB * 1024) {
            throw new \Exception('El archivo no puede superar los 5 MB.');
        }

        $carpeta = $this->carpetaVenta($idVenta);
        if (!is_dir($carpeta)) {
            mkdir($carpeta, 0755, true);
        }

        $nombre = $file->getRandomName();
        $file->move($carpeta, $nombre);

        return $nombre;
    }

    /**
     * Ubica la ruta física de un archivo de venta. Revisa primero la carpeta propia
     * de la venta y, si no existe, cae al directorio plano usado antes de esta carpeta por venta.
     */
    private function rutaArchivoVenta(int $idVenta, string $nombre): ?string
    {
        $rutaCarpeta = $this->carpetaVenta($idVenta) . $nombre;
        if (is_file($rutaCarpeta)) {
            return $rutaCarpeta;
        }

        $rutaPlana = self::ARCHIVOS_DIR . $nombre;
        if (is_file($rutaPlana)) {
            return $rutaPlana;
        }

        return null;
    }

    private function eliminarArchivoVenta(int $idVenta, ?string $nombre): void
    {
        if (empty($nombre)) {
            return;
        }
        $ruta = $this->rutaArchivoVenta($idVenta, $nombre);
        if ($ruta !== null) {
            unlink($ruta);
        }
    }

    private function eliminarCarpetaVenta(int $idVenta): void
    {
        $carpeta = $this->carpetaVenta($idVenta);
        if (!is_dir($carpeta)) {
            return;
        }
        foreach (glob($carpeta . '*') ?: [] as $archivo) {
            if (is_file($archivo)) {
                unlink($archivo);
            }
        }
        @rmdir($carpeta);
    }

    private function servirArchivoVenta(int $id, string $campo, string $prefijoDescarga)
    {
        $model = new VentasClaroModel();
        $venta = $model->find($id);

        if (!$venta || empty($venta[$campo])) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $ruta = $this->rutaArchivoVenta($id, $venta[$campo]);
        if ($ruta === null) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $extension = strtolower(pathinfo($ruta, PATHINFO_EXTENSION));
        $mimes     = ['pdf' => 'application/pdf', 'png' => 'image/png', 'jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg'];
        $mime      = $mimes[$extension] ?? 'application/octet-stream';

        return $this->response
            ->setHeader('Content-Type', $mime)
            ->setHeader('Content-Disposition', 'inline; filename="' . $prefijoDescarga . '_' . $id . '.' . $extension . '"')
            ->setBody(file_get_contents($ruta));
    }

    private function parsePrecioPaquete(?string $raw): float
    {
        if (empty($raw)) return 0;
        // "$ 1.500.000,50" → 1500000.50
        $clean = str_replace(['$', ' ', '.'], '', $raw);
        $clean = str_replace(',', '.', $clean);
        return (float) $clean;
    }

    private function guardarProductos(int $idVenta): void
    {
        $productosJson = $this->request->getPost('productos_json');
        if (empty($productosJson)) {
            return;
        }

        $productos = json_decode($productosJson, true);
        if (!is_array($productos) || empty($productos)) {
            return;
        }

        $model = new VentasClaroProductosModel();
        foreach ($productos as $p) {
            $model->insert([
                'id_venta'     => $idVenta,
                'tipo_paquete' => $p['tipo_paquete'] ?? null,
                'id_categoria' => $p['producto_id'] ?: null,
                'producto'     => $p['producto'],
                'id_plan'      => $p['plan_id'] ?: null,
                'plan'         => $p['plan'],
                'movimiento'   => $p['movimiento'],
                'cantidad'     => $p['cantidad'],
                'precio'       => $p['precio'],
            ]);
        }
    }
}
