<?php

namespace App\Controllers;

use App\Libraries\Calidad\Catalogo;
use App\Libraries\Calidad\Fraccion;

class MatrizCalidad extends BaseController
{
    private const ROLES_PERMITIDOS = ['1', '2', '7'];

    private function validarAcceso()
    {
        $session = session();
        if (!$session->get('user_id')) {
            return redirect()->to(base_url('/'));
        }
        if (!in_array((string)$session->get('user_idrol'), self::ROLES_PERMITIDOS, true)) {
            return redirect()->to(base_url('dashboard'))->with('error', 'No tienes permiso para acceder a este módulo.');
        }
        return null;
    }

    public function index()
    {
        if ($redir = $this->validarAcceso()) {
            return $redir;
        }

        $campanaId = (int)session()->get('user_idproyecto');
        $db        = \Config\Database::connect();

        // 1. Obtener el nombre exacto de la campaña activa
        $rowCamp = $db->table('campanas')
            ->select('nombre')
            ->where('id_campana', $campanaId)
            ->get()
            ->getRowArray();

        $nombreCampana = $rowCamp['nombre'] ?? "Campaña #{$campanaId}";

        $versiones = $db->table('matriz_versiones')
            ->where('id_campana', $campanaId)
            ->orderBy('activa', 'DESC')
            ->orderBy('id', 'DESC')
            ->get()
            ->getResultArray();

        // Calcular suma de pesos de etapas por versión para alertar si no suma 100%
        foreach ($versiones as &$v) {
            $suma = $db->table('matriz_etapas')
                ->selectSum('peso')
                ->where('version_id', $v['id'])
                ->get()
                ->getRowArray();
            $v['suma_pesos'] = (float)($suma['peso'] ?? 0);
        }

        // Plantillas disponibles de otras campañas para clonar
        $plantillas = $db->table('matriz_versiones')
            ->orderBy('id', 'ASC')
            ->get()
            ->getResultArray();

        return view('MatrizCalidad/index', [
            'title'      => 'Parametrización de Matriz de Calidad',
            'campanaId'  => $campanaId,
            'nombreCampana' => $nombreCampana,
            'versiones'  => $versiones,
            'plantillas' => $plantillas,
        ]);
    }

    public function crearVersion()
    {
        if ($redir = $this->validarAcceso()) {
            return $redir;
        }

        $campanaId   = (int)session()->get('user_idproyecto');
        $codigo      = trim((string)$this->request->getPost('codigo'));
        $nombre      = trim((string)$this->request->getPost('nombre'));
        $descripcion = trim((string)$this->request->getPost('descripcion'));

        if ($codigo === '' || $nombre === '') {
            return redirect()->back()->with('error', 'El código y el nombre de la versión son obligatorios.');
        }

        $db = \Config\Database::connect();

        $existe = $db->table('matriz_versiones')
            ->where('id_campana', $campanaId)
            ->where('codigo', $codigo)
            ->countAllResults();

        if ($existe > 0) {
            return redirect()->back()->with('error', "Ya existe una versión con el código '{$codigo}' en esta campaña.");
        }

        $db->table('matriz_versiones')->insert([
            'id_campana'      => $campanaId,
            'codigo'          => $codigo,
            'nombre'          => $nombre,
            'descripcion'     => $descripcion !== '' ? $descripcion : null,
            'activa'          => 0,
            'total_criterios' => 0,
        ]);

        $newId = (int)$db->insertID();
        return redirect()->to(base_url("matriz-calidad/editar/{$newId}"))
            ->with('success', 'Versión creada. Agrega las etapas y criterios hasta completar el 100%.');
    }

    public function clonarBase()
    {
        if ($redir = $this->validarAcceso()) {
            return $redir;
        }

        $campanaId   = (int)session()->get('user_idproyecto');
        $origenId    = (int)$this->request->getPost('origen_id');
        $nuevoCodigo = trim((string)$this->request->getPost('codigo'));
        $nuevoNombre = trim((string)$this->request->getPost('nombre'));

        if ($origenId <= 0 || $nuevoCodigo === '' || $nuevoNombre === '') {
            return redirect()->back()->with('error', 'Completa todos los datos para clonar la matriz.');
        }

        $db = \Config\Database::connect();
        $db->transException(true)->transStart();

        $origen = $db->table('matriz_versiones')->where('id', $origenId)->get()->getRowArray();
        if (!$origen) {
            return redirect()->back()->with('error', 'La plantilla origen no existe.');
        }

        $db->table('matriz_versiones')->insert([
            'id_campana'      => $campanaId,
            'codigo'          => $nuevoCodigo,
            'nombre'          => $nuevoNombre,
            'descripcion'     => $origen['descripcion'],
            'activa'          => 0,
            'total_criterios' => $origen['total_criterios'],
        ]);
        $nuevoId = (int)$db->insertID();

        foreach (['matriz_etapas', 'matriz_criterios', 'matriz_opciones', 'matriz_niveles'] as $tabla) {
            $filas = $db->table($tabla)->where('version_id', $origenId)->get()->getResultArray();
            foreach ($filas as $f) {
                unset($f['id']);
                $f['version_id'] = $nuevoId;
                $db->table($tabla)->insert($f);
            }
        }

        $db->transComplete();

        return redirect()->to(base_url("matriz-calidad/editar/{$nuevoId}"))
            ->with('success', 'Matriz clonada correctamente. Ya puedes editar sus etapas y pesos.');
    }

    public function activar(int $versionId)
    {
        if ($redir = $this->validarAcceso()) {
            return $redir;
        }

        $campanaId = (int)session()->get('user_idproyecto');
        $db        = \Config\Database::connect();

        $ver = $db->table('matriz_versiones')
            ->where('id', $versionId)
            ->where('id_campana', $campanaId)
            ->get()
            ->getRowArray();

        if (!$ver) {
            return redirect()->back()->with('error', 'La versión no pertenece a la campaña activa.');
        }

        // Validar que los pesos sumen exactamente 100 antes de activar
        $suma = $db->table('matriz_etapas')
            ->selectSum('peso')
            ->where('version_id', $versionId)
            ->get()
            ->getRowArray();

        $totalPeso = (float)($suma['peso'] ?? 0);
        if (abs($totalPeso - 100.0) > 0.001) {
            return redirect()->back()->with('error', "No se puede activar: los pesos de las etapas suman {$totalPeso}% y deben sumar exactamente 100%.");
        }

        $totalCrits = $db->table('matriz_criterios')->where('version_id', $versionId)->countAllResults();
        if ($totalCrits === 0) {
            return redirect()->back()->with('error', 'La matriz debe tener al menos un criterio configurado.');
        }

        $db->transException(true)->transStart();
        $db->table('matriz_versiones')->where('id_campana', $campanaId)->update(['activa' => 0]);
        $db->table('matriz_versiones')->where('id', $versionId)->update([
            'activa'          => 1,
            'total_criterios' => $totalCrits,
        ]);
        $db->transComplete();

        return redirect()->to(base_url('matriz-calidad'))
            ->with('success', "La matriz '{$ver['nombre']}' ahora es la matriz activa para esta campaña.");
    }

    public function editar(int $versionId)
    {
        if ($redir = $this->validarAcceso()) {
            return $redir;
        }

        $campanaId = (int)session()->get('user_idproyecto');
        $version   = Catalogo::versionPorId($versionId);

        if ((int)$version['id_campana'] !== $campanaId) {
            return redirect()->to(base_url('matriz-calidad'))->with('error', 'No tienes acceso a esta matriz.');
        }

        $db = \Config\Database::connect();
        $auditoriasCount = $db->table('auditorias')->where('version_id', $versionId)->countAllResults();

        $sumaPesos = 0;
        foreach ($version['etapas'] as $e) {
            $sumaPesos += (int)$e['peso'];
        }

        return view('MatrizCalidad/editar', [
            'title'           => 'Configurar Criterios · ' . $version['nombre'],
            'version'         => $version,
            'sumaPesos'       => $sumaPesos,
            'tieneAuditorias' => $auditoriasCount > 0,
        ]);
    }

    public function guardarEtapa(int $versionId)
    {
        if ($redir = $this->validarAcceso()) {
            return $redir;
        }

        $campanaId = (int)session()->get('user_idproyecto');
        $db        = \Config\Database::connect();

        $ver = $db->table('matriz_versiones')
            ->where('id', $versionId)
            ->where('id_campana', $campanaId)
            ->get()
            ->getRowArray();

        if (!$ver) {
            return redirect()->to(base_url('matriz-calidad'))->with('error', 'Matriz no encontrada.');
        }

        $etapaId     = (int)$this->request->getPost('etapa_id');
        $numero      = (int)$this->request->getPost('numero');
        $grupo       = trim((string)$this->request->getPost('grupo')) ?: 'Evaluación General';
        $nombre      = trim((string)$this->request->getPost('nombre'));
        $peso        = (int)$this->request->getPost('peso');
        $descripcion = trim((string)$this->request->getPost('descripcion'));
        $regla       = trim((string)$this->request->getPost('regla'));

        // Sub-criterios opcionales (arrays sub_nombre[] y sub_desc[])
        $subNombres = (array)$this->request->getPost('sub_nombre');
        $subDescs   = (array)$this->request->getPost('sub_desc');

        if ($nombre === '' || $peso <= 0 || $peso > 100 || $numero <= 0) {
            return redirect()->back()->with('error', 'Verifica el número de etapa, nombre y peso (entre 1% y 100%).');
        }

        $subLimpios = [];
        foreach ($subNombres as $idx => $sn) {
            $sn = trim((string)$sn);
            if ($sn !== '') {
                $subLimpios[] = [
                    'nombre'      => $sn,
                    'descripcion' => trim((string)($subDescs[$idx] ?? '')),
                ];
            }
        }

        $db->transException(true)->transStart();

        if ($etapaId > 0) {
            $etapaActual = $db->table('matriz_etapas')->where('id', $etapaId)->where('version_id', $versionId)->get()->getRowArray();
            if (!$etapaActual) {
                return redirect()->back()->with('error', 'Etapa no encontrada.');
            }
            $codEtapa = $etapaActual['codigo'];

            $db->table('matriz_etapas')->where('id', $etapaId)->update([
                'numero'          => $numero,
                'nombre'          => $nombre,
                'peso'            => $peso,
                'grupo'           => $grupo,
                'descripcion'     => $descripcion !== '' ? $descripcion : null,
                'regla'           => $regla !== '' ? $regla : null,
                'total_criterios' => max(count($subLimpios), 1),
            ]);
        } else {
            $codEtapa = 'e' . $numero . '_' . substr(uniqid(), -4);
            $db->table('matriz_etapas')->insert([
                'version_id'      => $versionId,
                'codigo'          => $codEtapa,
                'numero'          => $numero,
                'nombre'          => $nombre,
                'peso'            => $peso,
                'grupo'           => $grupo,
                'descripcion'     => $descripcion !== '' ? $descripcion : null,
                'regla'           => $regla !== '' ? $regla : null,
                'total_criterios' => max(count($subLimpios), 1),
            ]);
        }

        // Reconstruir criterios de esta etapa con peso exacto
        $db->table('matriz_criterios')
            ->where('version_id', $versionId)
            ->where('etapa_codigo', $codEtapa)
            ->delete();

        if (count($subLimpios) > 0) {
            $divisor   = count($subLimpios);
            $fraccion  = new Fraccion($peso, $divisor);
            $pesoFloat = $fraccion->aDecimal(6);
            $letras    = range('a', 'z');

            foreach ($subLimpios as $i => $sub) {
                $sufijo = $letras[$i] ?? ('_' . ($i + 1));
                $db->table('matriz_criterios')->insert([
                    'version_id'   => $versionId,
                    'codigo'       => $codEtapa . $sufijo,
                    'etapa_codigo' => $codEtapa,
                    'nombre'       => $sub['nombre'],
                    'descripcion'  => $sub['descripcion'] !== '' ? $sub['descripcion'] : null,
                    'orden'        => ($numero * 100) + $i + 1,
                    'peso'         => $pesoFloat,
                ]);
            }
        } else {
            $db->table('matriz_criterios')->insert([
                'version_id'   => $versionId,
                'codigo'       => $codEtapa,
                'etapa_codigo' => $codEtapa,
                'nombre'       => $nombre,
                'descripcion'  => $descripcion !== '' ? $descripcion : null,
                'orden'        => $numero * 100,
                'peso'         => $peso,
            ]);
        }

        // Reordenar correlativamente todos los criterios de la versión y actualizar contador
        $todosCrits = $db->table('matriz_criterios c')
            ->select('c.id')
            ->join('matriz_etapas e', 'e.version_id = c.version_id AND e.codigo = c.etapa_codigo')
            ->where('c.version_id', $versionId)
            ->orderBy('e.numero', 'ASC')
            ->orderBy('c.orden', 'ASC')
            ->get()
            ->getResultArray();

        $ord = 1;
        foreach ($todosCrits as $tc) {
            $db->table('matriz_criterios')->where('id', $tc['id'])->update(['orden' => $ord++]);
        }

        // Asegurar opciones y niveles si es versión nueva
        $tieneOpciones = $db->table('matriz_opciones')->where('version_id', $versionId)->countAllResults();
        if ($tieneOpciones === 0) {
            $db->table('matriz_opciones')->insertBatch([
                ['version_id' => $versionId, 'codigo' => 'c', 'nombre' => 'Cumple',              'factor' => 1.0000],
                ['version_id' => $versionId, 'codigo' => 'p', 'nombre' => 'Cumple parcialmente', 'factor' => 0.8000],
                ['version_id' => $versionId, 'codigo' => 'n', 'nombre' => 'No cumple',           'factor' => 0.0000],
            ]);
            $db->table('matriz_niveles')->insertBatch([
                ['version_id' => $versionId, 'orden' => 1, 'nombre' => 'Excelente',     'puntaje_minimo' => 95.00],
                ['version_id' => $versionId, 'orden' => 2, 'nombre' => 'Bueno',         'puntaje_minimo' => 90.00],
                ['version_id' => $versionId, 'orden' => 3, 'nombre' => 'En desarrollo', 'puntaje_minimo' => 85.00],
                ['version_id' => $versionId, 'orden' => 4, 'nombre' => 'Bajo',          'puntaje_minimo' => 80.00],
                ['version_id' => $versionId, 'orden' => 5, 'nombre' => 'Crítico',       'puntaje_minimo' => 0.00],
            ]);
        }

        $db->table('matriz_versiones')
            ->where('id', $versionId)
            ->update(['total_criterios' => count($todosCrits)]);

        $db->transComplete();

        return redirect()->to(base_url("matriz-calidad/editar/{$versionId}"))
            ->with('success', 'Etapa y criterios guardados correctamente.');
    }

    public function eliminarEtapa(int $versionId, int $etapaId)
    {
        if ($redir = $this->validarAcceso()) {
            return $redir;
        }

        $campanaId = (int)session()->get('user_idproyecto');
        $db        = \Config\Database::connect();

        $ver = $db->table('matriz_versiones')
            ->where('id', $versionId)
            ->where('id_campana', $campanaId)
            ->get()
            ->getRowArray();

        $etapa = $db->table('matriz_etapas')
            ->where('id', $etapaId)
            ->where('version_id', $versionId)
            ->get()
            ->getRowArray();

        if (!$ver || !$etapa) {
            return redirect()->back()->with('error', 'Registro no encontrado.');
        }

        $db->transException(true)->transStart();
        $db->table('matriz_criterios')
            ->where('version_id', $versionId)
            ->where('etapa_codigo', $etapa['codigo'])
            ->delete();
        $db->table('matriz_etapas')->where('id', $etapaId)->delete();

        $totalCrits = $db->table('matriz_criterios')->where('version_id', $versionId)->countAllResults();
        $db->table('matriz_versiones')->where('id', $versionId)->update(['total_criterios' => $totalCrits]);
        $db->transComplete();

        return redirect()->to(base_url("matriz-calidad/editar/{$versionId}"))
            ->with('success', 'Etapa eliminada.');
    }
}