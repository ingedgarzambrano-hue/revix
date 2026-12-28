<?php

namespace App\Controllers;

use App\Models\VentasImportarModel;

class VentasImportar extends BaseController
{
    public function index()
    {
        $session = \Config\Services::session();
        $id_agente  = $session->get('user_id');
        $rol        = $session->get('user_idrol');
        $campanaId  = $session->get('user_idproyecto');

        $data = [
            'page_title' => 'Panel de Control - Ventas'
        ];

        return view('ventas/subir_ventas', $data);
    }

    public function subir_archivo()
    {

        $archivo = $this->request->getFile('archivo');
        if (!$archivo->isValid()) {
            return "Error al subir archivo";
        }

        if ($archivo->getExtension() != 'csv') {
            return "Solo se permiten archivos CSV";
        }

        $model = new VentasImportarModel();

        $model->limpiarTabla();
        $handle = fopen($archivo->getTempName(), "r");

        fgetcsv($handle, 1000, ";");

        $formatosFecha = ['Y-m-d', 'd/m/Y', 'd-m-Y'];

        while (($data = fgetcsv($handle, 1000, ";")) !== FALSE) {

            $data = array_map('trim', $data);

            $numeroOrden = $data[0] ?? '';
            $estado = $data[1] ?? '';
            $motivo = $data[2] ?? '';
            $fecha = $data[3] ?? '';
            $anotacion = $data[4] ?? '';

            $errores = [];

            if (!$model->ordenExiste($numeroOrden)) {
                $errores[] = "Orden no existe";
            }

            $fechaNormalizada = null;
            foreach ($formatosFecha as $formato) {
                $fechaValida = \DateTime::createFromFormat($formato, $fecha);
                if ($fechaValida && $fechaValida->format($formato) === $fecha) {
                    $fechaNormalizada = $fechaValida->format('Y-m-d');
                    break;
                }
            }

            if ($fechaNormalizada === null) {
                $errores[] = "Fecha de gestión inválida, formato esperado aaaa-mm-dd";
            }

            $error = implode(" / ", $errores);

            $model->insert([
                "numero_orden" => $numeroOrden,
                "estado_orden" => $estado,
                "motivo_rechazo" => $motivo,
                "fecha_gestion" => $fechaNormalizada,
                "anotacion" => $anotacion,
                "error_validacion" => $error
            ]);
        }

        fclose($handle);

        $datos = $model->findAll();

        return $this->response->setJSON($datos);
    }

    public function actualizarVentas()
    {

        $db = \Config\Database::connect();
        $session = \Config\Services::session();
        $id_agente  = $session->get('user_id');

        $sql = "
            UPDATE ventas v
            JOIN ventas_importar_temp t
            ON v.numero_orden = t.numero_orden
            SET
            v.estado_orden_ekia = t.estado_orden,
            v.motivo_wa = t.motivo_rechazo,
            v.fecha_gestion = t.fecha_gestion,
            v.observacion_ekia = t.anotacion,
            v.usuario_actualiza = ".$id_agente."
            WHERE t.error_validacion IS NULL
            OR t.error_validacion = '' ";

        $db->query($sql);

        return "Ventas actualizadas correctamente";
    }
}
