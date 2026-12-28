<?php

namespace App\Controllers;

use App\Models\VentaModel;
use App\Models\VentasClaroModel;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Color;
use PhpOffice\PhpSpreadsheet\Style\Conditional;
use PhpOffice\PhpSpreadsheet\Style\ConditionalFormatting\ConditionalColorScale;
use PhpOffice\PhpSpreadsheet\Style\ConditionalFormatting\ConditionalFormatValueObject;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;

class Reportes extends BaseController
{

    public function index()
    {
        $session = \Config\Services::session();
        $id_agente  = $session->get('user_id');
        $rol        = $session->get('user_idrol');
        $campanaId  = $session->get('user_idproyecto');

        $data = [
            'page_title' => 'Generar Reportes'
        ];

        $modelVenta = new VentaModel();
        $data['id_rol'] = $rol;
        $data['id_campana'] = $campanaId;
        return view('Reportes/Reportes-ventas', $data);
    }

    public function pbi()
    {
        $session = \Config\Services::session();
        $rol        = $session->get('user_idrol');
        $campanaId  = $session->get('user_idproyecto');

        $data['id_rol'] = $rol;
        $data['id_campana'] = $campanaId;
        $data = [
            'page_title' => 'Reporte de ventas'
        ];
        return view('Reportes/pbi', $data);
    }

    public function diario()
    {
        $data = [
            'page_title' => 'Resumen diario'
        ];
        return view('Reportes/resumen_diario', $data);
    }

    public function semanal()
    {
        $data = [
            'page_title' => 'Resumen semanal'
        ];
        return view('Reportes/resumen_semanal', $data);
    }

    public function mensual()
    {
        $data = [
            'page_title' => 'Resumen mensual'
        ];
        return view('Reportes/resumen_mensual', $data);
    }

    public function getMensual()
    {
        $ano = $this->request->getPost('ano');
        $db = \Config\Database::connect();
        try {

            $query = $db->query(
                "CALL sp_reporte_ventas_mes(?)",
                [$ano]
            );
            $resultados = $query->getResultArray();
            $query->freeResult();

            $query2 = $db->query(
                "CALL sp_reporte_leads_mes(?)",
                [$ano]
            );
            $resultados2 = $query2->getResultArray();
            $query2->freeResult();

            while ($db->connID->more_results()) {
                $db->connID->next_result();
            }

            $data = [
                'ventas' => $resultados,
                'leads' => $resultados2
            ];

            return $this->response->setJSON([
                'status' => true,
                'data' => $data
            ]);
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'status' => false,
                'mensaje' => $e->getMessage()
            ]);
        }
    }

    public function getDiario()
    {
        $session = \Config\Services::session();
        $campanaId  = $session->get('user_idproyecto');
        $fechaIni = $this->request->getPost('fechaInicio');
        $fechaFin = $this->request->getPost('fechaFin');

        $db = \Config\Database::connect();

        $query = $db->query("CALL sp_fb_abs_diario(?, ?, ?)", [$fechaIni, $fechaFin, $campanaId]);

        $resultados = $query->getResultArray();

        return $this->response->setJSON($resultados);
    }

    public function getSemana()
    {
        $session = \Config\Services::session();
        $campanaId  = $session->get('user_idproyecto');
        $fechaIni = $this->request->getPost('fechaInicio');
        $fechaFin = $this->request->getPost('fechaFin');

        $db = \Config\Database::connect();

        $query = $db->query("CALL sp_fb_abs_semanal(?, ?)", [$fechaIni, $fechaFin]);

        $resultados = $query->getResultArray();

        $resultados = array_reverse($resultados);

        return $this->response->setJSON($resultados);
    }

    public function exportarVentas()
    {
        $session = \Config\Services::session();
        $id_agente  = $session->get('user_id');
        $rol        = $session->get('user_idrol');
        $campanaId  = $session->get('user_idproyecto');

        $fechaInicio = $this->request->getGet('fecha_inicio');
        $fechaFin    = $this->request->getGet('fecha_fin');

        $db = \Config\Database::connect();
        $builder = $db->table('ventas');

        $modelVenta = new VentaModel();
        $ventas = $modelVenta->reporteVentaAgente($fechaInicio, $fechaFin, $campanaId);

        // 3. Crear el Excel
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Títulos de cabecera
        $cabeceras = ['ID', 'FECHA DE VENTA', 'ASESOR DE VENTA', 'NOMBRE COMPLETO DEL CLIENTE', 'IDENTIFICACION',    'FECHA DE EXPEDICION', 'SEXO',  'CORREO ELECTRONICO', 'CELULAR DE GRABACION O LLAMADA', 'CELULAR PORTADO O MIGRADO', 'CELULAR ADICIONAL',    'DEPARTAMENTO',    'CIUDAD / MUNICIPIOS',    'DIRECCION DE ENVIO DE SINCARD', 'BARRIO y/o COMPLEMENTO DE DIRECCION',    'TIPO DE VENTA', 'NIP', 'FECHA DE VENCIMIENTO', 'NUMERO DE ORDEN', 'TIPO DE PLAN', 'PRECIO',    'OPERADOR ANTERIOR', 'MODALIDAD DE PLAN ACTUAL A PORTAR', 'MODELO DE CELULAR', 'ESTADO DE LA VENTA', 'OBSERVACION', 'REFERIDO', 'TIPO DE ENTREGA ESCOGIGO EN EKIA', 'ESTADO ORDEN', 'RESULTADO WA', 'MOTIVO WA', 'ESTADO ORDEN EKIA', 'OBSERVACION EKIA', 'OBSERVACION BACKOFFICE', 'FECHA CREACIÓN', 'HORA', 'FECHA ACTUALIZACION', 'USUARIO ACTUALIZÓ'];

        $sheet->fromArray($cabeceras, NULL, 'A1');

        // Estilo para la cabecera (Azul Primary como tus info-boxes)
        $estiloCabecera = [
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '007BFF']
            ],
        ];
        $sheet->getStyle('A1:AL1')->applyFromArray($estiloCabecera);

        // 4. Llenar datos (escritura en bloque, no celda por celda)
        $filas = [];
        foreach ($ventas as $v) {
            $filas[] = [
                $v->id_venta, $v->dia_venta, $v->agente, $v->cliente, $v->identificacion,
                $v->dia_expedicion, $v->sexo, $v->correo, $v->celular_llamada, $v->celular_migrado, $v->celular_adicional,
                $v->departamento, $v->municipio, $v->direccion_envio_sim, $v->barrio, $v->tipo_venta,
                $v->nip, $v->dia_vencimiento, $v->numero_orden, $v->producto, $v->precio, $v->operador_anterior,
                $v->modalidad, $v->modelo_celular, $v->estado_venta, $v->observacion, $v->referido,
                $v->tipo_entrega_ekia, $v->estado_orden, $v->resultado_wa, $v->motivo_wa,
                $v->estado_orden_ekia, $v->observacion_ekia, $v->observacion_backoffice,
                $v->fecha_creacion, $v->hora, $v->fecha_actualizacion, $v->nombre_actualiza,
            ];
        }
        $sheet->fromArray($filas, null, 'A2');

        // Ancho fijo de columnas (evita el costo de autosize celda por celda)
	for ($i = 1; $i <= 38; $i++) {
		$col = Coordinate::stringFromColumnIndex($i);
		$sheet->getColumnDimension($col)->setWidth(18);
	}
/*        foreach (range('A', 'Z') as $col) {
            $sheet->getColumnDimension($col)->setWidth(18);
        }

	foreach (range('AA', 'AL') as $col) {
	    $sheet->getColumnDimension($col)->setWidth(18);
	}
*/
        // 5. Salida del archivo
        $nombreDoc = "Reporte_ventas_" . $fechaInicio . "_al_" . $fechaFin . ".xlsx";

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $nombreDoc . '"');
        header('Cache-Control: max-age=0');

        $writer = new Xlsx($spreadsheet);
        $writer->setPreCalculateFormulas(false);
        $writer->save('php://output');
        exit();
    }

    public function exportarEquipos()
    {
        $session = \Config\Services::session();
        $id_agente  = $session->get('user_id');
        $rol        = $session->get('user_idrol');
        $campanaId  = $session->get('user_idproyecto');

        $fechaInicio = $this->request->getGet('fecha_inicio');
        $fechaFin    = $this->request->getGet('fecha_fin');

        $db = \Config\Database::connect();
        $builder = $db->table('ventas');

        $modelVenta = new VentaModel();
        $ventas = $modelVenta->reporteVentaEquipos($fechaInicio, $fechaFin, $campanaId);

        // 3. Crear el Excel
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Títulos de cabecera
        $cabeceras = ['ID', 'FECHA DE VENTA', 'ASESOR DE VENTA', 'NOMBRE COMPLETO DEL CLIENTE', 'IDENTIFICACION',    'FECHA DE EXPEDICION',    'CORREO ELECTRONICO', 'CELULAR DE GRABACION O LLAMADA', 'CELULAR A CONTACTAR',    'DEPARTAMENTO',    'CIUDAD / MUNICIPIOS',    'DIRECCION DE ENVIO DE SINCARD', 'BARRIO y/o COMPLEMENTO DE DIRECCION',    'EQUIPO VENDIDO', 'CODIGO DE EKIA EXPRESS', 'NUMERO DE ORDEN', 'FINANCIADO',    'CUOTA INICIAL', 'PAGO QUINCENAL', 'REPORTE DE RIESGO', 'INTERNET', 'OBSERVACION', 'ESTADO', 'FECHA ACTUALIZACION'];

        $sheet->fromArray($cabeceras, NULL, 'A1');

        // Estilo para la cabecera (Azul Primary como tus info-boxes)
        $estiloCabecera = [
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '007BFF']
            ],
        ];
        $sheet->getStyle('A1:X1')->applyFromArray($estiloCabecera);

        // 4. Llenar datos (escritura en bloque, no celda por celda)
        $filas = [];
        foreach ($ventas as $v) {
            $filas[] = [
                $v->id_venta_equipo, $v->dia_venta, $v->agente, $v->cliente, $v->identificacion,
                $v->cuenta_cedula, $v->correo, $v->celular_llamada, $v->celular_whatsapp,
                $v->departamento, $v->municipio, $v->direccion_envio_sim, $v->barrio, $v->equipo,
                $v->codigo, $v->numero_orden, $v->financiado, $v->cuota_inicial, $v->quincena,
                $v->reporte_riesgo, $v->internet, $v->observacion, $v->resultado, $v->fecha_actualizacion,
            ];
        }
        $sheet->fromArray($filas, null, 'A2');

        // Ancho fijo de columnas (evita el costo de autosize celda por celda)
        foreach (range('A', 'X') as $col) {
            $sheet->getColumnDimension($col)->setWidth(18);
        }

        // 5. Salida del archivo
        $nombreDoc = "Reporte_equipos_" . $fechaInicio . "_al_" . $fechaFin . ".xlsx";

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $nombreDoc . '"');
        header('Cache-Control: max-age=0');

        $writer = new Xlsx($spreadsheet);
        $writer->setPreCalculateFormulas(false);
        $writer->save('php://output');
        exit();
    }

    public function exportarSemanal()
    {
        $fechaIni = $this->request->getGet('fechaInicio');
        $fechaFin = $this->request->getGet('fechaFin');

        $db = \Config\Database::connect();

        $query = $db->query(
            "CALL sp_fb_abs_semanal(?, ?)",
            [$fechaIni, $fechaFin]
        );

        $datos = $query->getResultArray();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Estilo para la cabecera (Azul Primary como tus info-boxes)
        $estiloCabecera = [
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '007BFF']
            ],
        ];
        $sheet->getStyle('A1:T1')->applyFromArray($estiloCabecera);

        // Encabezados
        $sheet->setCellValue('A1', 'Semana');
        $sheet->setCellValue('B1', 'Fecha Inicio');
        $sheet->setCellValue('C1', 'Fecha Fin');
        $sheet->setCellValue('D1', 'Spend');
        $sheet->setCellValue('E1', 'Impressions');
        $sheet->setCellValue('F1', 'Frequency');
        $sheet->setCellValue('G1', 'Reach');
        $sheet->setCellValue('H1', 'CPR');
        $sheet->setCellValue('I1', '% Conversion Clicks Reach');
        $sheet->setCellValue('J1', 'Clicks');
        $sheet->setCellValue('K1', 'CPC');
        $sheet->setCellValue('L1', '% Conversion Leads/Click');
        $sheet->setCellValue('M1', 'Conversaciones (leads)');
        $sheet->setCellValue('N1', 'CPL');
        $sheet->setCellValue('O1', 'Ventas Leads');
        $sheet->setCellValue('P1', '% Conversion Lead');
        $sheet->setCellValue('Q1', 'CPA Leads');
        $sheet->setCellValue('R1', 'Ventas Totales');
        $sheet->setCellValue('S1', '% Conversion Ajustado');
        $sheet->setCellValue('T1', 'CPA Ajustado');

        $fila = 2;

        foreach ($datos as $row) {

            $sheet->setCellValue('A' . $fila, $row['semana']);
            $sheet->setCellValue('B' . $fila, $row['fecha_inicio']);
            $sheet->setCellValue('C' . $fila, $row['fecha_fin']);
            $sheet->setCellValue('D' . $fila, $row['spend']);
            $sheet->setCellValue('E' . $fila, $row['impressions']);
            $sheet->setCellValue('F' . $fila, $row['frequency']);
            $sheet->setCellValue('G' . $fila, $row['reach']);
            $sheet->setCellValue('H' . $fila, $row['cpr']);
            $sheet->setCellValue('I' . $fila, $row['convCliclc']);
            $sheet->setCellValue('J' . $fila, $row['clicks']);
            $sheet->setCellValue('K' . $fila, $row['cpc']);
            $sheet->setCellValue('L' . $fila, $row['porconverLeadsClick']);
            $sheet->setCellValue('M' . $fila, $row['leads']);
            $sheet->setCellValue('N' . $fila, $row['cpl']);
            $sheet->setCellValue('O' . $fila, $row['totalleads']);
            $sheet->setCellValue('P' . $fila, $row['porconvleads']);
            $sheet->setCellValue('Q' . $fila, $row['cpaleads']);
            $sheet->setCellValue('R' . $fila, $row['total']);
            $sheet->setCellValue('S' . $fila, $row['porconvajustado']);
            $sheet->setCellValue('T' . $fila, $row['cpaajustado']);
            $fila++;
        }

        $ultimaFila = $fila - 1;
        if ($ultimaFila >= 2) {
            $sheet->getStyle("D2:D{$ultimaFila}")->getNumberFormat()->setFormatCode('#,##0');
            $sheet->getStyle("E2:E{$ultimaFila}")->getNumberFormat()->setFormatCode('#,##0');
            $sheet->getStyle("G2:G{$ultimaFila}")->getNumberFormat()->setFormatCode('#,##0');
            $sheet->getStyle("J2:J{$ultimaFila}")->getNumberFormat()->setFormatCode('#,##0');
            $sheet->getStyle("K2:K{$ultimaFila}")->getNumberFormat()->setFormatCode('#,##0');
            $sheet->getStyle("M2:M{$ultimaFila}")->getNumberFormat()->setFormatCode('#,##0');
            $sheet->getStyle("N2:N{$ultimaFila}")->getNumberFormat()->setFormatCode('#,##0');
            $sheet->getStyle("O2:O{$ultimaFila}")->getNumberFormat()->setFormatCode('#,##0');
            $sheet->getStyle("Q2:Q{$ultimaFila}")->getNumberFormat()->setFormatCode('#,##0');
            $sheet->getStyle("R2:R{$ultimaFila}")->getNumberFormat()->setFormatCode('#,##0');
            $sheet->getStyle("T2:T{$ultimaFila}")->getNumberFormat()->setFormatCode('#,##0');
        }

        $writer = new Xlsx($spreadsheet);
        $writer->setPreCalculateFormulas(false);

        $filename = 'Reporte_Semanal_' . date('Ymd_His') . '.xlsx';

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header("Content-Disposition: attachment; filename=\"$filename\"");
        header('Cache-Control: max-age=0');

        $writer->save('php://output');
        exit;
    }

    public function exportarDiario()
    {
        $session = \Config\Services::session();
        $campanaId  = $session->get('user_idproyecto');
        $fechaIni = $this->request->getGet('fechaInicio');
        $fechaFin = $this->request->getGet('fechaFin');

        $db = \Config\Database::connect();

        $query = $db->query(
            "CALL sp_fb_abs_diario(?, ?, ?)",
            [$fechaIni, $fechaFin, $campanaId]
        );

        $datos = $query->getResultArray();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Estilo para la cabecera (Azul Primary como tus info-boxes)
        $estiloCabecera = [
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '007BFF']
            ],
        ];
        $sheet->getStyle('A1:T1')->applyFromArray($estiloCabecera);

        // Encabezados
        $sheet->setCellValue('A1', 'Fecha');
        $sheet->setCellValue('B1', 'Spend');
        $sheet->setCellValue('C1', 'Impressions');
        $sheet->setCellValue('D1', 'Frequency');
        $sheet->setCellValue('E1', 'Reach');
        $sheet->setCellValue('F1', 'CPR');
        $sheet->setCellValue('G1', '% Conversion Clicks Reach');
        $sheet->setCellValue('H1', 'Clicks');
        $sheet->setCellValue('I1', 'CPC');
        $sheet->setCellValue('J1', '% Conversion Leads/Click');
        $sheet->setCellValue('K1', 'Conversaciones (leads)');
        $sheet->setCellValue('L1', 'CPL');
        $sheet->setCellValue('M1', 'Ventas Leads');
        $sheet->setCellValue('N1', '% Conversion Lead');
        $sheet->setCellValue('O1', 'CPA Leads');
        $sheet->setCellValue('P1', 'Ventas Totales');
        $sheet->setCellValue('Q1', '% Conversion Ajustado');
        $sheet->setCellValue('R1', 'CPA Ajustado');

        $fila = 2;

        foreach ($datos as $row) {

            $sheet->setCellValue('A' . $fila, $row['fecha']);
            $sheet->setCellValue('B' . $fila, $row['spend']);
            $sheet->setCellValue('C' . $fila, $row['impressions']);
            $sheet->setCellValue('D' . $fila, $row['frequency']);
            $sheet->setCellValue('E' . $fila, $row['reach']);
            $sheet->setCellValue('F' . $fila, $row['cpr']);
            $sheet->setCellValue('G' . $fila, $row['conversion_clicks']);
            $sheet->setCellValue('H' . $fila, $row['clics_enlace']);
            $sheet->setCellValue('I' . $fila, $row['cpc']);
            $sheet->setCellValue('J' . $fila, $row['conversion_leads_clic']);
            $sheet->setCellValue('K' . $fila, $row['conversion_leads']);
            $sheet->setCellValue('L' . $fila, $row['cpl']);
            $sheet->setCellValue('M' . $fila, $row['leads']);
            $sheet->setCellValue('N' . $fila, $row['porconvleads']);
            $sheet->setCellValue('O' . $fila, $row['cpaleads']);
            $sheet->setCellValue('P' . $fila, $row['total']);
            $sheet->setCellValue('Q' . $fila, $row['porconvajustado']);
            $sheet->setCellValue('R' . $fila, $row['cpaajustado']);
            $fila++;
        }

        $ultimaFila = $fila - 1;
        if ($ultimaFila >= 2) {
            $sheet->getStyle("B2:B{$ultimaFila}")->getNumberFormat()->setFormatCode('#,##0');
            $sheet->getStyle("C2:C{$ultimaFila}")->getNumberFormat()->setFormatCode('#,##0');
            $sheet->getStyle("E2:E{$ultimaFila}")->getNumberFormat()->setFormatCode('#,##0');
            $sheet->getStyle("H2:H{$ultimaFila}")->getNumberFormat()->setFormatCode('#,##0');
            $sheet->getStyle("I2:I{$ultimaFila}")->getNumberFormat()->setFormatCode('#,##0');
            $sheet->getStyle("K2:K{$ultimaFila}")->getNumberFormat()->setFormatCode('#,##0');
            $sheet->getStyle("L2:L{$ultimaFila}")->getNumberFormat()->setFormatCode('#,##0');
            $sheet->getStyle("O2:O{$ultimaFila}")->getNumberFormat()->setFormatCode('#,##0');
            $sheet->getStyle("P2:P{$ultimaFila}")->getNumberFormat()->setFormatCode('#,##0');
            $sheet->getStyle("R2:R{$ultimaFila}")->getNumberFormat()->setFormatCode('#,##0');
        }

        $writer = new Xlsx($spreadsheet);
        $writer->setPreCalculateFormulas(false);

        $filename = 'Reporte_Diario_' . date('Ymd_His') . '.xlsx';

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header("Content-Disposition: attachment; filename=\"$filename\"");
        header('Cache-Control: max-age=0');

        $writer->save('php://output');
        exit;
    }

    public function exportarMensual()
    {
        $ano = $this->request->getGet('ano');

        $db = \Config\Database::connect();

        $query = $db->query("CALL sp_reporte_ventas_mes(?)", [$ano]);
        $datos = $query->getResultArray();

        $query2 = $db->query("CALL sp_reporte_leads_mes(?)", [$ano]);
        $datos2 = $query2->getResultArray();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Estilo para la cabecera (Azul Primary como tus info-boxes)
        $estiloCabecera = [
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '007BFF']
            ],
        ];
        $sheet->getStyle('A1:T1')->applyFromArray($estiloCabecera);

        // Encabezados
        $sheet->setCellValue('A1', 'Item');
        $sheet->setCellValue('B1', 'Enero');
        $sheet->setCellValue('C1', 'Febrero');
        $sheet->setCellValue('D1', 'Marzo');
        $sheet->setCellValue('E1', 'Abril');
        $sheet->setCellValue('F1', 'Mayo');
        $sheet->setCellValue('G1', 'Junio');
        $sheet->setCellValue('H1', 'Julio');
        $sheet->setCellValue('I1', 'Agosto');
        $sheet->setCellValue('J1', 'Septiembre');
        $sheet->setCellValue('K1', 'Octubre');
        $sheet->setCellValue('L1', 'Noviembre');
        $sheet->setCellValue('M1', 'Diciembre');
        $fila = 2;

        foreach ($datos as $row) {

            $sheet->setCellValue('A' . $fila, $row['item']);
            $sheet->setCellValue('B' . $fila, $row['Enero']);
            $sheet->setCellValue('C' . $fila, $row['Febrero']);
            $sheet->setCellValue('D' . $fila, $row['Marzo']);
            $sheet->setCellValue('E' . $fila, $row['Abril']);
            $sheet->setCellValue('F' . $fila, $row['Mayo']);
            $sheet->setCellValue('G' . $fila, $row['Junio']);
            $sheet->setCellValue('H' . $fila, $row['Julio']);
            $sheet->setCellValue('I' . $fila, $row['Agosto']);
            $sheet->setCellValue('J' . $fila, $row['Septiembre']);
            $sheet->setCellValue('K' . $fila, $row['Octubre']);
            $sheet->setCellValue('L' . $fila, $row['Noviembre']);
            $sheet->setCellValue('M' . $fila, $row['Diciembre']);
            $fila++;
        }

        foreach ($datos2 as $row) {

            $sheet->setCellValue('A' . $fila, $row['item']);
            $sheet->setCellValue('B' . $fila, $row['Enero']);
            $sheet->setCellValue('C' . $fila, $row['Febrero']);
            $sheet->setCellValue('D' . $fila, $row['Marzo']);
            $sheet->setCellValue('E' . $fila, $row['Abril']);
            $sheet->setCellValue('F' . $fila, $row['Mayo']);
            $sheet->setCellValue('G' . $fila, $row['Junio']);
            $sheet->setCellValue('H' . $fila, $row['Julio']);
            $sheet->setCellValue('I' . $fila, $row['Agosto']);
            $sheet->setCellValue('J' . $fila, $row['Septiembre']);
            $sheet->setCellValue('K' . $fila, $row['Octubre']);
            $sheet->setCellValue('L' . $fila, $row['Noviembre']);
            $sheet->setCellValue('M' . $fila, $row['Diciembre']);
            $fila++;
        }

        $ultimaFila = $fila - 1;
        if ($ultimaFila >= 2) {
            $sheet->getStyle("B2:B{$ultimaFila}")->getNumberFormat()->setFormatCode('#,##0');
            $sheet->getStyle("C2:C{$ultimaFila}")->getNumberFormat()->setFormatCode('#,##0');
            $sheet->getStyle("D2:D{$ultimaFila}")->getNumberFormat()->setFormatCode('#,##0');
            $sheet->getStyle("E2:E{$ultimaFila}")->getNumberFormat()->setFormatCode('#,##0');
            $sheet->getStyle("F2:F{$ultimaFila}")->getNumberFormat()->setFormatCode('#,##0');
            $sheet->getStyle("G2:G{$ultimaFila}")->getNumberFormat()->setFormatCode('#,##0');
            $sheet->getStyle("H2:H{$ultimaFila}")->getNumberFormat()->setFormatCode('#,##0');
            $sheet->getStyle("I2:I{$ultimaFila}")->getNumberFormat()->setFormatCode('#,##0');
            $sheet->getStyle("J2:J{$ultimaFila}")->getNumberFormat()->setFormatCode('#,##0');
            $sheet->getStyle("K2:K{$ultimaFila}")->getNumberFormat()->setFormatCode('#,##0');
            $sheet->getStyle("L2:L{$ultimaFila}")->getNumberFormat()->setFormatCode('#,##0');
            $sheet->getStyle("M2:M{$ultimaFila}")->getNumberFormat()->setFormatCode('#,##0');
        }

        $writer = new Xlsx($spreadsheet);
        $writer->setPreCalculateFormulas(false);

        $filename = 'Reporte_Mensual_' . date('Ymd_His') . '.xlsx';

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header("Content-Disposition: attachment; filename=\"$filename\"");
        header('Cache-Control: max-age=0');

        $writer->save('php://output');
        exit;
    }

    public function exportarHoraHoraClaro()
    {
        $cortesValidos = ['11:30' => '11:30:00', '14:30' => '14:30:00', '17:30' => '17:30:00'];
        $corteEtiquetas = ['11:30' => '11:30 am', '14:30' => '2:30 pm', '17:30' => '5:30 pm'];

        $corte = $this->request->getGet('corte');
        if (!array_key_exists($corte, $cortesValidos)) {
            $corte = '11:30';
        }
        $corteHora = $cortesValidos[$corte];
        $corteEtiqueta = $corteEtiquetas[$corte];

        $metaServiciosDigitados  = (int) $this->request->getGet('meta_servicios_digitados');
        $metaInternetDigitados   = (int) $this->request->getGet('meta_internet_digitados');
        $metaServiciosInstalados = (int) $this->request->getGet('meta_servicios_instalados');
        $metaInternetInstalados  = (int) $this->request->getGet('meta_internet_instalados');

        $model = new VentasClaroModel();
        $datos = $model->reporteHoraHora($corteHora);

        $calcularFila = function ($aliado, $meta, $ejecucion, $antes) {
            $cumplimiento = $meta > 0 ? round(($ejecucion / $meta) * 100) : 0;
            if ($antes > 0) {
                $variacion = round((($ejecucion - $antes) / $antes) * 100);
            } else {
                $variacion = $ejecucion > 0 ? 100 : 0;
            }

            // fromArray() trata el entero 0 como su valor "nulo" por defecto (comparación
            // laxa 0 == null), dejando la celda vacía; se castea a string para evitarlo.
            return [$aliado, (string) $meta, (string) $ejecucion, $cumplimiento . '%', (string) $antes, $variacion . '%'];
        };

        $filas = [
            $calcularFila('SERVICIOS DIGITADOS', $metaServiciosDigitados, $datos['servicios_digitados']['hoy'], $datos['servicios_digitados']['antes']),
            $calcularFila('INTERNET DIGITADOS', $metaInternetDigitados, $datos['internet_digitados']['hoy'], $datos['internet_digitados']['antes']),
            $calcularFila('SERVICIOS INSTALADOS', $metaServiciosInstalados, $datos['servicios_instalados']['hoy'], $datos['servicios_instalados']['antes']),
            $calcularFila('INTERNET INSTALADOS', $metaInternetInstalados, $datos['internet_instalados']['hoy'], $datos['internet_instalados']['antes']),
        ];

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $cabeceras = [
            'ALIADO',
            "META CORTE {$corteEtiqueta}",
            'EJECUCIÓN CORTE',
            '% CUMPLIMIENTO',
            'EJECUCIÓN 8 DÍAS ANTES',
            'VARIACIÓN',
        ];

        $sheet->fromArray($cabeceras, null, 'A1');
        $sheet->fromArray($filas, null, 'A2');

        $estiloCabecera = [
            'font'      => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
            'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'E52020']],
        ];
        $sheet->getStyle('A1:F1')->applyFromArray($estiloCabecera);

        $sheet->getStyle('A1:F5')->applyFromArray([
            'borders' => ['allBorders' => ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN]],
        ]);
        $sheet->getStyle('B2:F5')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('A2:A5')->getFont()->setBold(true);

        foreach (['A' => 26, 'B' => 20, 'C' => 18, 'D' => 16, 'E' => 22, 'F' => 14] as $col => $ancho) {
            $sheet->getColumnDimension($col)->setWidth($ancho);
        }

        $hoy = date('Y-m-d');
        $nombreDoc = "Reporte_Hora_Hora_Claro_{$hoy}_{$corte}.xlsx";

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $nombreDoc . '"');
        header('Cache-Control: max-age=0');

        $writer = new Xlsx($spreadsheet);
        $writer->setPreCalculateFormulas(false);
        $writer->save('php://output');
        exit;
    }

    public function exportarMapaCalor()
    {
        $fechaInicio = $this->request->getGet('fecha_inicio');
        $fechaFin    = $this->request->getGet('fecha_fin');

        $model = new VentasClaroModel();
        $datos = $model->reporteMapaCalor($fechaInicio, $fechaFin);

        $matriz   = [];
        $fechas   = [];
        $agentes  = [];
        foreach ($datos as $d) {
            $matriz[$d['agente']][$d['fecha']] = (int) $d['total'];
            $fechas[$d['fecha']]   = true;
            $agentes[$d['agente']] = true;
        }
        $fechas  = array_keys($fechas);
        sort($fechas);
        $agentes = array_keys($agentes);
        sort($agentes);

        $meses = [
            1 => 'ENERO', 2 => 'FEBRERO', 3 => 'MARZO', 4 => 'ABRIL', 5 => 'MAYO', 6 => 'JUNIO',
            7 => 'JULIO', 8 => 'AGOSTO', 9 => 'SEPTIEMBRE', 10 => 'OCTUBRE', 11 => 'NOVIEMBRE', 12 => 'DICIEMBRE',
        ];
        $mesTitulo = $meses[(int) date('n', strtotime($fechaInicio))] ?? '';

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $totalColumnas = 2 + count($fechas); // AGENTES + fechas + Total general
        $ultimaCol = Coordinate::stringFromColumnIndex($totalColumnas);

        $estiloRojo = [
            'font'      => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
            'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'E52020']],
        ];

        // Título
        $sheet->setCellValue('A1', "MAPA DE CALOR {$mesTitulo}");
        $sheet->mergeCells("A1:{$ultimaCol}1");
        $sheet->getStyle("A1:{$ultimaCol}1")->applyFromArray($estiloRojo);
        $sheet->getStyle('A1')->getFont()->setSize(16);
        $sheet->getRowDimension(1)->setRowHeight(28);

        // Encabezado
        $cabecera = array_merge(['AGENTES'], $fechas, ['Total general']);
        $sheet->fromArray($cabecera, null, 'A2');
        $sheet->getStyle("A2:{$ultimaCol}2")->applyFromArray($estiloRojo);

        // Filas de datos
        $fila = 3;
        $totalesPorFecha = array_fill_keys($fechas, 0);
        $granTotal = 0;
        foreach ($agentes as $agente) {
            $valores = [$agente];
            $totalAgente = 0;
            foreach ($fechas as $fecha) {
                $valor = $matriz[$agente][$fecha] ?? 0;
                $valores[] = (string) $valor;
                $totalAgente += $valor;
                $totalesPorFecha[$fecha] += $valor;
            }
            $valores[] = (string) $totalAgente;
            $granTotal += $totalAgente;

            $sheet->fromArray($valores, null, "A{$fila}");
            $fila++;
        }
        $filaTotal = $fila;

        // Fila de totales
        $filaTotales = array_merge(['Total general'], array_map(fn ($f) => (string) $totalesPorFecha[$f], $fechas), [(string) $granTotal]);
        $sheet->fromArray($filaTotales, null, "A{$filaTotal}");
        $sheet->getStyle("A{$filaTotal}:{$ultimaCol}{$filaTotal}")->applyFromArray($estiloRojo);

        // Bordes y alineación de toda la tabla
        $sheet->getStyle("A2:{$ultimaCol}{$filaTotal}")->applyFromArray([
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
        ]);
        $sheet->getStyle("B3:{$ultimaCol}{$filaTotal}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle("A3:A" . ($filaTotal - 1))->getFont()->setBold(false);

        // Mapa de calor: escala de color roja-amarilla-verde nativa de Excel
        $crearEscala = function (string $rango) use ($sheet) {
            $conditional = new Conditional();
            $conditional->setConditionType(Conditional::CONDITION_COLORSCALE);

            $colorScale = new ConditionalColorScale();
            $colorScale->setMinimumConditionalFormatValueObject(new ConditionalFormatValueObject('min'));
            $colorScale->setMidpointConditionalFormatValueObject(new ConditionalFormatValueObject('percentile', 50));
            $colorScale->setMaximumConditionalFormatValueObject(new ConditionalFormatValueObject('max'));
            $colorScale->setMinimumColor(new Color('FFF8696B'));
            $colorScale->setMidpointColor(new Color('FFFFEB84'));
            $colorScale->setMaximumColor(new Color('FF63BE7B'));
            $colorScale->setSqRef($rango, $sheet);

            $conditional->setColorScale($colorScale);
            $sheet->setConditionalStyles($rango, [$conditional]);
        };

        if (count($fechas) > 0 && count($agentes) > 0) {
            $ultimaColFecha = Coordinate::stringFromColumnIndex(1 + count($fechas));
            $crearEscala("B3:{$ultimaColFecha}" . ($filaTotal - 1)); // celdas agente x fecha
            $crearEscala("{$ultimaCol}3:{$ultimaCol}" . ($filaTotal - 1)); // columna Total general
            $crearEscala("B{$filaTotal}:{$ultimaColFecha}{$filaTotal}"); // fila Total general
        }

        // Anchos de columna
        $sheet->getColumnDimension('A')->setWidth(32);
        foreach ($fechas as $i => $fecha) {
            $sheet->getColumnDimension(Coordinate::stringFromColumnIndex(2 + $i))->setWidth(13);
        }
        $sheet->getColumnDimension($ultimaCol)->setWidth(14);

        $nombreDoc = "Mapa_Calor_Claro_{$fechaInicio}_al_{$fechaFin}.xlsx";

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $nombreDoc . '"');
        header('Cache-Control: max-age=0');

        $writer = new Xlsx($spreadsheet);
        $writer->setPreCalculateFormulas(false);
        $writer->save('php://output');
        exit;
    }

    public function exportarVentasClaro()
    {
        $session   = \Config\Services::session();
        $campanaId = $session->get('user_idproyecto');

        $fechaInicio = $this->request->getGet('fecha_inicio');
        $fechaFin    = $this->request->getGet('fecha_fin');

        $model  = new VentasClaroModel();
        $ventas = $model->reporteVentaClaro($fechaInicio, $fechaFin, $campanaId);

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $cabeceras = [
            'ID',
            'FECHA VENTA',
            'ASESOR',
            'TIPO VENTA',
            'TIPO CLIENTE',
            'NOMBRE CLIENTE',
            'TIPO DOCUMENTO',
            'IDENTIFICACIÓN',
            'FECHA NACIMIENTO',
            'SEXO',
            'TEL. GRABACIÓN',
            'TELÉFONO 1',
            'TELÉFONO 2',
            'CORREO',
            'DEPARTAMENTO',
            'MUNICIPIO',
            'DIRECCIÓN',
            'BARRIO',
            'ESTRATO',
            'PAQUETE',
            'PRODUCTO',
            'PLAN',
            'TOTAL PRODUCTO',
            'FECHA AGENDA',
            'FRANJA',
            'CUENTA',
            'OT',
            'REGIONAL',
            'TIPO CONTRATO',
            'REFERIDO',
            'VALIDACIÓN IDENTIDAD',
            'ESTADO VENTA',
            'OBSERVACIONES',
            'FECHA INSTALACIÓN',
            'ESTADO ORDEN',
            'SUBESTADO ORDEN',
            'MOTIVO CANCELACIÓN',
            'OBSERVACIÓN ORDEN',
            'FECHA CREACIÓN',
            'FECHA ACTUALIZACIÓN',
            'USUARIO ACTUALIZÓ',
        ];

        $sheet->fromArray($cabeceras, null, 'A1');

        $lastCol = 'AQ';
        $estiloCabecera = [
            'font'      => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
            'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'E52020']],
        ];
        $sheet->getStyle("A1:{$lastCol}1")->applyFromArray($estiloCabecera);

        $filas = [];
        foreach ($ventas as $v) {
            $filas[] = [
                $v['id_venta'], $v['dia_venta'], $v['agente'], $v['tipo_venta'], $v['tipo_cliente'],
                $v['cliente_nombre'], $v['tipo_documento'], $v['documento_numero'], $v['fecha_nacimiento'],
                $v['sexo'], $v['telefono_grabacion'], $v['telefono_1'], $v['telefono_2'], $v['correo'],
                $v['departamento'], $v['municipio'], $v['direccion'], $v['barrio'], $v['estrato'],
                $v['tipo_paquete'], $v['producto'], $v['plan'], $v['total_producto'], $v['fecha_agenda'], $v['franja'], $v['cuenta'],
                $v['ot'], $v['regional'], $v['tipo_contrato'], $v['referido'], $v['validacion_identidad'],
                $v['estado_venta'], $v['observaciones'], $v['fecha_instalacion'], $v['estado_orden'],
                $v['subestado_orden'], $v['motivo_cancelacion'], $v['observacion_orden'],
                $v['fecha_creacion'], $v['fecha_actualizacion'], $v['nombre_actualiza'],
            ];
        }
        $sheet->fromArray($filas, null, 'A2');

        // Ancho fijo de columnas (evita el costo de autosize celda por celda)
        foreach (range('A', 'Z') as $col) {
            $sheet->getColumnDimension($col)->setWidth(18);
        }
        foreach (['AA', 'AB', 'AC', 'AD', 'AE', 'AF', 'AG', 'AH', 'AI', 'AJ', 'AK', 'AL', 'AM', 'AN', 'AO', 'AP', 'AQ'] as $col) {
            $sheet->getColumnDimension($col)->setWidth(18);
        }

        $nombreDoc = "Reporte_Claro_{$fechaInicio}_al_{$fechaFin}.xlsx";

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $nombreDoc . '"');
        header('Cache-Control: max-age=0');

        $writer = new Xlsx($spreadsheet);
        $writer->setPreCalculateFormulas(false);
        $writer->save('php://output');
        exit();
    }
    
    public function exportarVentasClaroProducto()
    {
        $session   = \Config\Services::session();
        $campanaId = $session->get('user_idproyecto');

        $fechaInicio = $this->request->getGet('fecha_inicio');
        $fechaFin    = $this->request->getGet('fecha_fin');

        $model  = new VentasClaroModel();
        $ventas = $model->reporteVentaClaroProducto($fechaInicio, $fechaFin, $campanaId);

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $cabeceras = [
            'ID',
            'FECHA VENTA',
            'ASESOR',
            'TIPO VENTA',
            'TIPO CLIENTE',
            'NOMBRE CLIENTE',
            'TIPO DOCUMENTO',
            'IDENTIFICACIÓN',
            'FECHA NACIMIENTO',
            'SEXO',
            'TEL. GRABACIÓN',
            'TELÉFONO 1',
            'TELÉFONO 2',
            'CORREO',
            'DEPARTAMENTO',
            'MUNICIPIO',
            'DIRECCIÓN',
            'BARRIO',
            'ESTRATO',
            'PAQUETE',
            'PRODUCTO',
            'PLAN',
            'MOVIMIENTO',
            'CANTIDAD',
            'PRECIO',
            'TOTAL PRODUCTO',
            'FECHA AGENDA',
            'FRANJA',
            'CUENTA',
            'OT',
            'REGIONAL',
            'TIPO CONTRATO',
            'REFERIDO',
            'VALIDACIÓN IDENTIDAD',
            'ESTADO VENTA',
            'OBSERVACIONES',
            'FECHA INSTALACIÓN',
            'ESTADO ORDEN',
            'SUBESTADO ORDEN',
            'MOTIVO CANCELACIÓN',
            'OBSERVACIÓN ORDEN',
            'FECHA CREACIÓN',
            'FECHA ACTUALIZACIÓN',
            'USUARIO ACTUALIZÓ',
        ];

        $sheet->fromArray($cabeceras, null, 'A1');

        $lastCol = 'AR';
        $estiloCabecera = [
            'font'      => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
            'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'E52020']],
        ];
        $sheet->getStyle("A1:{$lastCol}1")->applyFromArray($estiloCabecera);

        $filas = [];
        foreach ($ventas as $v) {
            $filas[] = [
                $v['id_venta'], $v['dia_venta'], $v['agente'], $v['tipo_venta'], $v['tipo_cliente'],
                $v['cliente_nombre'], $v['tipo_documento'], $v['documento_numero'], $v['fecha_nacimiento'],
                $v['sexo'], $v['telefono_grabacion'], $v['telefono_1'], $v['telefono_2'], $v['correo'],
                $v['departamento'], $v['municipio'], $v['direccion'], $v['barrio'], $v['estrato'],
                $v['tipo_paquete'], $v['producto'], $v['plan'], $v['movimiento'], $v['cantidad'],
                $v['precio'], $v['total_producto'], $v['fecha_agenda'], $v['franja'], $v['cuenta'],
                $v['ot'], $v['regional'], $v['tipo_contrato'], $v['referido'], $v['validacion_identidad'],
                $v['estado_venta'], $v['observaciones'], $v['fecha_instalacion'], $v['estado_orden'],
                $v['subestado_orden'], $v['motivo_cancelacion'], $v['observacion_orden'],
                $v['fecha_creacion'], $v['fecha_actualizacion'], $v['nombre_actualiza'],
            ];
        }
        $sheet->fromArray($filas, null, 'A2');

        // Ancho fijo de columnas (evita el costo de autosize celda por celda)
        foreach (range('A', 'Z') as $col) {
            $sheet->getColumnDimension($col)->setWidth(18);
        }
        foreach (['AA', 'AB', 'AC', 'AD', 'AE', 'AF', 'AG', 'AH', 'AI', 'AJ', 'AK', 'AL', 'AM', 'AN', 'AO', 'AP', 'AQ', 'AR'] as $col) {
            $sheet->getColumnDimension($col)->setWidth(18);
        }

        $nombreDoc = "Reporte_Claro_{$fechaInicio}_al_{$fechaFin}.xlsx";

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $nombreDoc . '"');
        header('Cache-Control: max-age=0');

        $writer = new Xlsx($spreadsheet);
        $writer->setPreCalculateFormulas(false);
        $writer->save('php://output');
        exit();
    }
}
