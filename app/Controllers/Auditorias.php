<?php

namespace App\Controllers;

use App\Libraries\Calidad\Catalogo;
use App\Libraries\Calidad\ReglasCalidad;
use App\Models\AuditoriaModel;
use InvalidArgumentException;

class Auditorias extends BaseController
{
    private const ROLES_PERMITIDOS = ['1', '2', '7'];

    private function validarAcceso()
    {
        $session = session();
        if (!$session->get('user_id')) {
            return redirect()->to(base_url('/'));
        }
        $rol = (string)$session->get('user_idrol');
        if (!in_array($rol, self::ROLES_PERMITIDOS, true)) {
            return redirect()->to(base_url('dashboard'))->with('error', 'No tienes permiso para acceder al módulo de Auditoría.');
        }
        return null;
    }

    private function nombreUsuarioSesion(): string
    {
        $s = session();
        return trim((string)($s->get('user_nombre') ?: $s->get('nombre') ?: $s->get('usuario') ?: 'Auditor'));
    }

    public function index()
    {
        if ($redir = $this->validarAcceso()) {
            return $redir;
        }

        $campanaId = (int)session()->get('user_idproyecto');
        $model     = new AuditoriaModel();

        $filtros = [
            'asesor'  => trim((string)$this->request->getGet('asesor')),
            'auditor' => trim((string)$this->request->getGet('auditor')),
            'version' => trim((string)$this->request->getGet('version')),
            'estado'  => trim((string)$this->request->getGet('estado')),
            'critico' => trim((string)$this->request->getGet('critico')),
            'desde'   => trim((string)$this->request->getGet('desde')),
            'hasta'   => trim((string)$this->request->getGet('hasta')),
        ];

        $opciones  = $model->opcionesFiltro($campanaId);
        $resultado = $model->listar($filtros, $campanaId, 2000);
        $resumen   = $model->calcularResumenPanel($resultado['filas']);

        $db = \Config\Database::connect();
        $versionesCampana = $db->table('matriz_versiones')
            ->where('id_campana', $campanaId)
            ->orderBy('id', 'ASC')
            ->get()
            ->getResultArray();

        return view('Auditorias/index', [
            'title'      => 'Panel de Calidad · Auditorías',
            'filtros'    => $filtros,
            'auditorias' => $resultado['filas'],
            'total'      => $resultado['total'],
            'resumen'    => $resumen,
            'asesores'   => $opciones['asesores'],
            'auditores'  => $opciones['auditores'],
            'versiones'  => $versionesCampana,
        ]);
    }

    public function nueva()
    {
        if ($redir = $this->validarAcceso()) {
            return $redir;
        }

        $campanaId = (int)session()->get('user_idproyecto');
        $version   = Catalogo::versionActivaCampana($campanaId);
        if (!$version) {
            return redirect()->to(base_url('matriz-calidad'))
                ->with('error', 'Esta campaña aún no tiene una matriz de calidad activa configurada.');
        }

        $model     = new AuditoriaModel();

        return view('Auditorias/nueva', [
            'title'    => 'Nueva Auditoría · Matriz de Calidad',
            'version'  => $version,
            'auditor'  => $this->nombreUsuarioSesion(),
            'asesores' => $model->listarAsesoresCampana($campanaId),
            'datos'    => [
                'fecha' => date('Y-m-d'),
                'tipo'  => Catalogo::TIPOS_ESCUCHA[0],
                'items' => [],
                'obs'   => [],
            ],
            'errores'  => [],
        ]);
    }

    public function guardar()
    {
        if ($redir = $this->validarAcceso()) {
            return $redir;
        }

        $session   = session();
        $campanaId = (int)$session->get('user_idproyecto');
        $version   = Catalogo::versionActivaCampana($campanaId);
        if (!$version) {
            return redirect()->to(base_url('matriz-calidad'))
                ->with('error', 'Esta campaña aún no tiene una matriz de calidad activa configurada.');
        }

        $usuarioId = (int)$session->get('user_id');
        $auditor   = $this->nombreUsuarioSesion();

        $fecha       = trim((string)$this->request->getPost('fecha'));
        $asesor      = trim((string)$this->request->getPost('asesor'));
        $cuenta      = trim((string)$this->request->getPost('cuenta'));
        $tipo        = trim((string)$this->request->getPost('tipo'));
        $items       = (array)$this->request->getPost('items');
        $obs         = (array)$this->request->getPost('obs');
        $critInfo    = (bool)$this->request->getPost('crit_info');
        $critAcep    = (bool)$this->request->getPost('crit_acep');
        $critDet     = trim((string)$this->request->getPost('crit_det'));
        $hallazgos   = trim((string)$this->request->getPost('hallazgos'));
        $fortalezas  = trim((string)$this->request->getPost('fortalezas'));
        $compromiso  = trim((string)$this->request->getPost('compromiso'));
        $responsable = trim((string)$this->request->getPost('responsable'));
        $revision    = trim((string)$this->request->getPost('revision'));

        $errores = [];
        $hoy     = date('Y-m-d');
        $manana  = date('Y-m-d', strtotime('+1 day'));

        if ($fecha === '' || $fecha < '2020-01-01' || $fecha > $manana) {
            $errores[] = 'La fecha de auditoría no es válida o es futura.';
        }
        if ($asesor === '' || mb_strlen($asesor) > Catalogo::MAX_CORTO) {
            $errores[] = 'Indique el asesor evaluado (máximo 150 caracteres).';
        }
        if ($cuenta === '' || mb_strlen($cuenta) > Catalogo::MAX_CUENTA) {
            $errores[] = 'Indique el número de cuenta (máximo 80 caracteres).';
        }
        if (!in_array($tipo, Catalogo::TIPOS_ESCUCHA, true)) {
            $errores[] = 'Seleccione un tipo de escucha válido.';
        }
        if ($responsable !== '' && !in_array($responsable, Catalogo::RESPONSABLES, true)) {
            $errores[] = 'Seleccione un responsable de seguimiento válido.';
        }
        if ($revision !== '' && $fecha !== '' && $revision < $fecha) {
            $errores[] = 'La fecha de nueva revisión no puede ser anterior a la fecha de auditoría.';
        }

        // Validar criterios faltantes por etapa
        $etapasFaltantes = [];
        foreach ($version['etapas'] as $e) {
            foreach ($version['criterios'] as $codCrit => $c) {
                if ($c['etapa'] === $e['codigo'] && empty($items[$codCrit])) {
                    $etapasFaltantes[$e['codigo']] = "{$e['numero']} {$e['nombre']}";
                }
            }
        }
        if (!empty($etapasFaltantes)) {
            $errores[] = 'Faltan criterios por calificar en: ' . implode(', ', $etapasFaltantes) . '.';
        }

        $puntaje = 0.0;
        $nivel   = '';
        $detalle = [];
        if (empty($errores)) {
            try {
                $puntaje = ReglasCalidad::calcularPuntaje($items, $version);
                $nivel   = ReglasCalidad::nivelDe($puntaje, $version);
                $detalle = ReglasCalidad::detalleRespuestas($items, $version);
            } catch (InvalidArgumentException $ex) {
                $errores[] = $ex->getMessage();
            }
        }

        if (!empty($errores)) {
            $model = new AuditoriaModel();
            return view('Auditorias/nueva', [
                'title'    => 'Nueva Auditoría · Matriz de Calidad',
                'version'  => $version,
                'auditor'  => $auditor,
                'asesores' => $model->listarAsesoresCampana($campanaId),
                'datos'    => [
                    'fecha'       => $fecha ?: $hoy,
                    'asesor'      => $asesor,
                    'cuenta'      => $cuenta,
                    'tipo'        => $tipo,
                    'items'       => $items,
                    'obs'         => $obs,
                    'crit_info'   => $critInfo,
                    'crit_acep'   => $critAcep,
                    'crit_det'    => $critDet,
                    'hallazgos'   => $hallazgos,
                    'fortalezas'  => $fortalezas,
                    'compromiso'  => $compromiso,
                    'responsable' => $responsable,
                    'revision'    => $revision,
                ],
                'errores'  => $errores,
            ]);
        }

        $obsLimpias = ReglasCalidad::limpiarObservaciones($obs, $version);
        $criticos   = [];
        if ($critInfo) {
            $criticos[] = Catalogo::CONTROL_INFO;
        }
        if ($critAcep) {
            $criticos[] = Catalogo::CONTROL_ACEPTACION;
        }

        $cabecera = [
            'id_campana'              => $campanaId,
            'origen'                  => 'APLICACION',
            'fecha'                   => $fecha,
            'auditor'                 => $auditor,
            'asesor'                  => $asesor,
            'numero_cuenta'           => $cuenta,
            'tipo_escucha'            => $tipo,
            'puntaje_total'           => $puntaje,
            'nivel'                   => $nivel,
            'detalle_critico'         => $critDet !== '' ? $critDet : null,
            'hallazgos'               => $hallazgos !== '' ? $hallazgos : null,
            'fortalezas'              => $fortalezas !== '' ? $fortalezas : null,
            'compromiso'              => $compromiso !== '' ? $compromiso : null,
            'responsable_seguimiento' => $responsable !== '' ? $responsable : null,
            'fecha_revision'          => $revision !== '' ? $revision : null,
            'estado_seguimiento'      => ($revision !== '' || $responsable !== '') ? 'PENDIENTE' : 'NO_APLICA',
            'registrado_por_id'       => $usuarioId ?: null,
        ];

        $model = new AuditoriaModel();
        $id    = $model->registrarAuditoria($cabecera, (int)$version['id'], $detalle, $obsLimpias, $criticos);

        return redirect()->to(base_url("auditorias/detalle/{$id}"))
            ->with('success', "Auditoría #{$id} registrada con puntaje {$puntaje}% ({$nivel}).");
    }

    public function detalle(int $id)
    {
        if ($redir = $this->validarAcceso()) {
            return $redir;
        }

        $campanaId = (int)session()->get('user_idproyecto');
        $model     = new AuditoriaModel();
        $auditoria = $model->obtenerDetalle($id, $campanaId);

        if (!$auditoria) {
            return redirect()->to(base_url('auditorias'))->with('error', 'La auditoría solicitada no existe en esta campaña.');
        }

        return view('Auditorias/detalle', [
            'title'     => "Detalle Auditoría #{$id}",
            'auditoria' => $auditoria,
            'version'   => Catalogo::versionPorId((int)$auditoria['version_id']),
        ]);
    }

    public function seguimiento(int $id)
    {
        if ($redir = $this->validarAcceso()) {
            return $redir;
        }

        $campanaId = (int)session()->get('user_idproyecto');
        $model     = new AuditoriaModel();
        $auditoria = $model->obtenerDetalle($id, $campanaId);

        if (!$auditoria) {
            return redirect()->to(base_url('auditorias'))->with('error', 'La auditoría no existe.');
        }

        $estado      = trim((string)$this->request->getPost('estado'));
        $fecha       = trim((string)$this->request->getPost('fecha')) ?: date('Y-m-d');
        $resultado   = trim((string)$this->request->getPost('resultado'));
        $observacion = trim((string)$this->request->getPost('observacion'));

        if (!in_array($estado, ['PENDIENTE', 'REALIZADO'], true)) {
            return redirect()->back()->with('error', 'Estado de seguimiento inválido.');
        }
        if ($estado === 'REALIZADO') {
            if ($fecha < $auditoria['fecha'] || $fecha > date('Y-m-d', strtotime('+1 day'))) {
                return redirect()->back()->with('error', 'La fecha del seguimiento debe estar entre la fecha de auditoría y hoy.');
            }
            if ($resultado === '') {
                return redirect()->back()->with('error', 'Describa el resultado del seguimiento.');
            }
        }

        $model->registrarSeguimiento($id, [
            'estado'            => $estado,
            'fecha_seguimiento' => $estado === 'REALIZADO' ? $fecha : null,
            'resultado'         => $resultado !== '' ? $resultado : null,
            'observacion'       => $observacion !== '' ? $observacion : null,
            'registrado_por'    => $this->nombreUsuarioSesion(),
            'usuario_id'        => (int)session()->get('user_id') ?: null,
        ]);

        $msg = $estado === 'REALIZADO' ? 'Seguimiento marcado como realizado.' : 'Seguimiento reabierto (pendiente).';
        return redirect()->to(base_url("auditorias/detalle/{$id}"))->with('success', $msg);
    }

    public function exportarCsv()
    {
        if ($redir = $this->validarAcceso()) {
            return $redir;
        }

        $campanaId = (int)session()->get('user_idproyecto');
        $model     = new AuditoriaModel();

        $filtros = [
            'asesor'  => trim((string)$this->request->getGet('asesor')),
            'auditor' => trim((string)$this->request->getGet('auditor')),
            'version' => trim((string)$this->request->getGet('version')),
            'estado'  => trim((string)$this->request->getGet('estado')),
            'critico' => trim((string)$this->request->getGet('critico')),
            'desde'   => trim((string)$this->request->getGet('desde')),
            'hasta'   => trim((string)$this->request->getGet('hasta')),
        ];

        $res = $model->listar($filtros, $campanaId, null);
        $csv = $model->construirCsv($res['filas']);

        return $this->response
            ->setHeader('Content-Type', 'text/csv; charset=utf-8')
            ->setHeader('Content-Disposition', 'attachment; filename="auditorias_calidad_' . date('Y-m-d') . '.csv"')
            ->setBody($csv);
    }
}