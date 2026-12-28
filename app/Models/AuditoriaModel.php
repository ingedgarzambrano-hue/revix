<?php

namespace App\Models;

use App\Libraries\Calidad\Catalogo;
use App\Libraries\Calidad\ReglasCalidad;
use CodeIgniter\Model;
use RuntimeException;

class AuditoriaModel extends Model
{
    protected $table      = 'auditorias';
    protected $primaryKey = 'id';

    public function registrarAuditoria(array $cabecera, int $versionId, array $respuestasDetalle, array $observaciones, array $criticos): int
    {
        $db = \Config\Database::connect();
        $db->transException(true)->transStart();

        $ver = $db->table('matriz_versiones')->where('id', $versionId)->get()->getRowArray();
        if (!$ver) {
            throw new RuntimeException("La versión de matriz '{$versionId}' no existe en la base de datos.");
        }
        $vid = (int)$ver['id'];

        $cabecera['version_id'] = $vid;
        $db->table('auditorias')->insert($cabecera);
        $auditoriaId = (int)$db->insertID();

        foreach ($respuestasDetalle as $r) {
            $db->table('auditoria_respuestas')->insert([
                'auditoria_id'     => $auditoriaId,
                'version_id'       => $vid,
                'criterio_codigo'  => $r['criterio_codigo'],
                'respuesta'        => $r['respuesta'],
                'factor'           => $r['factor'],
                'peso'             => $r['peso'],
                'puntaje_obtenido' => $r['puntaje_obtenido'],
            ]);
        }

        foreach ($observaciones as $etapa => $texto) {
            $db->table('auditoria_observaciones')->insert([
                'auditoria_id' => $auditoriaId,
                'version_id'   => $vid,
                'etapa_codigo' => $etapa,
                'observacion'  => $texto,
            ]);
        }

        foreach ($criticos as $codCritico) {
            $db->table('auditoria_controles_criticos')->insert([
                'auditoria_id'   => $auditoriaId,
                'control_codigo' => $codCritico,
            ]);
        }

        $db->transComplete();
        return $auditoriaId;
    }

    public function registrarSeguimiento(int $auditoriaId, array $seg): ?array
    {
        $db = \Config\Database::connect();
        $db->transException(true)->transStart();

        $existe = $db->table('auditorias')->where('id', $auditoriaId)->get()->getRowArray();
        if (!$existe) {
            $db->transRollback();
            return null;
        }

        $db->table('auditoria_seguimientos')->insert([
            'auditoria_id'      => $auditoriaId,
            'estado'            => $seg['estado'],
            'fecha_seguimiento' => $seg['fecha_seguimiento'] ?? null,
            'resultado'         => $seg['resultado'] ?? null,
            'observacion'       => $seg['observacion'] ?? null,
            'registrado_por'    => $seg['registrado_por'] ?? null,
            'usuario_id'        => $seg['usuario_id'] ?? null,
            'origen'            => 'APLICACION',
        ]);

        $db->table('auditorias')
            ->where('id', $auditoriaId)
            ->update(['estado_seguimiento' => $seg['estado']]);

        $db->transComplete();
        return $this->obtenerDetalle($auditoriaId);
    }

    public function opcionesFiltro(int $campanaId): array
    {
        $db = \Config\Database::connect();

        $asesores = $db->table('auditorias')
            ->select('DISTINCT(asesor) AS asesor', false)
            ->where('id_campana', $campanaId)
            ->orderBy('asesor', 'ASC')
            ->get()
            ->getResultArray();

        $auditores = $db->table('auditorias')
            ->select('DISTINCT(auditor) AS auditor', false)
            ->where('id_campana', $campanaId)
            ->orderBy('auditor', 'ASC')
            ->get()
            ->getResultArray();

        return [
            'asesores'  => array_column($asesores, 'asesor'),
            'auditores' => array_column($auditores, 'auditor'),
        ];
    }

    public function listar(array $filtros, int $campanaId, ?int $limite = 2000): array
    {
        $db      = \Config\Database::connect();
        $builder = $db->table('auditorias a')
            ->select('a.*, v.codigo AS version_codigo, v.nombre AS version_nombre')
            ->join('matriz_versiones v', 'v.id = a.version_id')
            ->where('a.id_campana', $campanaId);

        if (!empty($filtros['asesor'])) {
            $builder->where('a.asesor', $filtros['asesor']);
        }
        if (!empty($filtros['auditor'])) {
            $builder->where('a.auditor', $filtros['auditor']);
        }
        if (!empty($filtros['version'])) {
            $builder->where('v.codigo', $filtros['version']);
        }
        if (!empty($filtros['desde'])) {
            $builder->where('a.fecha >=', $filtros['desde']);
        }
        if (!empty($filtros['hasta'])) {
            $builder->where('a.fecha <=', $filtros['hasta']);
        }
        if (!empty($filtros['estado'])) {
            $builder->where('a.estado_seguimiento', $filtros['estado']);
        }
        if (($filtros['critico'] ?? '') === 'si') {
            $builder->where('EXISTS (SELECT 1 FROM auditoria_controles_criticos c WHERE c.auditoria_id = a.id)', null, false);
        } elseif (($filtros['critico'] ?? '') === 'no') {
            $builder->where('NOT EXISTS (SELECT 1 FROM auditoria_controles_criticos c WHERE c.auditoria_id = a.id)', null, false);
        }

        $totalBuilder = clone $builder;
        $total        = (int)$totalBuilder->countAllResults();

        $builder->orderBy('a.creado_en', 'DESC')->orderBy('a.id', 'DESC');
        if ($limite !== null && $limite > 0) {
            $builder->limit($limite);
        }

        $filas = $builder->get()->getResultArray();
        $filas = $this->adjuntarDetalles($filas);

        return ['filas' => $filas, 'total' => $total];
    }

    public function obtenerDetalle(int $id, ?int $campanaId = null): ?array
    {
        $db      = \Config\Database::connect();
        $builder = $db->table('auditorias a')
            ->select('a.*, v.codigo AS version_codigo, v.nombre AS version_nombre')
            ->join('matriz_versiones v', 'v.id = a.version_id')
            ->where('a.id', $id);

        if ($campanaId !== null) {
            $builder->where('a.id_campana', $campanaId);
        }

        $fila = $builder->get()->getRowArray();
        if (!$fila) {
            return null;
        }

        return $this->adjuntarDetalles([$fila])[0];
    }

    public function listarAsesoresCampana(int $campanaId): array
    {
        $db = \Config\Database::connect();

        // Ajusta los nombres de columnas si tu tabla usuarios usa otros nombres (ej. nombres, apellidos, estado)
        $query = $db->table('usuarios')
            ->select("id_usuario AS id, TRIM(nombre) AS nombre_completo", false)
            ->where('activo', 1)
            ->where('id_rol', 5)
            ->groupStart()
                ->where('id_campana', $campanaId)
                ->orWhere('id_campana', 0)
            ->groupEnd()
            ->orderBy('nombre_completo', 'ASC')
            ->get();

        return $query ? $query->getResultArray() : [];
    }

    private function adjuntarDetalles(array $filas): array
    {
        if (empty($filas)) {
            return [];
        }

        $db    = \Config\Database::connect();
        $porId = [];
        foreach ($filas as $f) {
            $id = (int)$f['id'];
            $f['respuestas_raw'] = [];
            $f['items']          = [];
            $f['obs']            = [];
            $f['criticos']       = [];
            $f['seguimientos']   = [];
            $porId[$id]          = $f;
        }

        foreach (array_chunk(array_keys($porId), 500) as $bloque) {
            $resps = $db->table('auditoria_respuestas r')
                ->select('r.auditoria_id, r.criterio_codigo, r.respuesta, r.factor, r.peso, r.puntaje_obtenido')
                ->join('matriz_criterios c', 'c.version_id = r.version_id AND c.codigo = r.criterio_codigo')
                ->whereIn('r.auditoria_id', $bloque)
                ->orderBy('r.auditoria_id, c.orden')
                ->get()->getResultArray();

            foreach ($resps as $r) {
                $aid = (int)$r['auditoria_id'];
                $porId[$aid]['respuestas_raw'][]           = $r;
                $porId[$aid]['items'][$r['criterio_codigo']] = $r['respuesta'];
            }

            $obs = $db->table('auditoria_observaciones o')
                ->select('o.auditoria_id, o.etapa_codigo, o.observacion')
                ->join('matriz_etapas e', 'e.version_id = o.version_id AND e.codigo = o.etapa_codigo')
                ->whereIn('o.auditoria_id', $bloque)
                ->orderBy('o.auditoria_id, e.numero')
                ->get()->getResultArray();

            foreach ($obs as $o) {
                $porId[(int)$o['auditoria_id']]['obs'][$o['etapa_codigo']] = $o['observacion'];
            }

            $crits = $db->table('auditoria_controles_criticos')
                ->select('auditoria_id, control_codigo')
                ->whereIn('auditoria_id', $bloque)
                ->get()->getResultArray();

            foreach ($crits as $c) {
                $porId[(int)$c['auditoria_id']]['criticos'][] = $c['control_codigo'];
            }

            $segs = $db->table('auditoria_seguimientos')
                ->whereIn('auditoria_id', $bloque)
                ->orderBy('auditoria_id, id')
                ->get()->getResultArray();

            foreach ($segs as $s) {
                $porId[(int)$s['auditoria_id']]['seguimientos'][] = $s;
            }
        }

        foreach ($porId as &$a) {
            $v               = Catalogo::versionPorId((int)$a['version_id']);
            $a['etapas_pct'] = ReglasCalidad::porcentajesEtapa($a['respuestas_raw'], $v);
            $a['crit_info']  = in_array(Catalogo::CONTROL_INFO, $a['criticos'], true);
            $a['crit_acep']  = in_array(Catalogo::CONTROL_ACEPTACION, $a['criticos'], true);
            $a['es_critica'] = !empty($a['criticos']);
            $a['nivel_css']  = ReglasCalidad::cssNivel($a['nivel'] ?? 'Crítico');
        }

        return array_values($porId);
    }

    public function calcularResumenPanel(array $auditorias): array
    {
        $v     = Catalogo::version(Catalogo::VERSION_ACTIVA);
        $total = count($auditorias);
        $n     = max($total, 1);

        $sumaScore = 0.0;
        $criticas  = 0;
        $bajo85    = 0;

        $conteoNivel = [];
        foreach ($v['niveles'] as $niv) {
            $conteoNivel[$niv['nombre']] = 0;
        }

        $acumEtapa = [];
        $porAsesor = [];

        foreach ($auditorias as $a) {
            $sc = (float)$a['puntaje_total'];
            $sumaScore += $sc;
            if (!empty($a['es_critica'])) {
                $criticas++;
            }
            if ($sc < 85) {
                $bajo85++;
            }
            $nivNombre = $a['nivel'] ?? 'Crítico';
            $conteoNivel[$nivNombre] = ($conteoNivel[$nivNombre] ?? 0) + 1;

            foreach ($a['etapas_pct'] as $codEtapa => $pct) {
                if ($pct !== null) {
                    $acumEtapa[$codEtapa][] = (float)$pct;
                }
            }

            $as = $a['asesor'];
            if (!isset($porAsesor[$as])) {
                $porAsesor[$as] = ['asesor' => $as, 'cantidad' => 0, 'suma' => 0.0];
            }
            $porAsesor[$as]['cantidad']++;
            $porAsesor[$as]['suma'] += $sc;
        }

        $etapasOrdenadas = [];
        foreach ($v['etapas'] as $e) {
            $cod = $e['codigo'];
            if (!empty($acumEtapa[$cod])) {
                $prom = array_sum($acumEtapa[$cod]) / count($acumEtapa[$cod]);
                $etapasOrdenadas[] = [
                    'numero'     => $e['numero'],
                    'nombre'     => $e['nombre'],
                    'porcentaje' => round($prom, 2),
                ];
            }
        }
        usort($etapasOrdenadas, fn($x, $y) => $x['porcentaje'] <=> $y['porcentaje']);

        $asesoresOrdenados = [];
        foreach ($porAsesor as $item) {
            $prom  = round($item['suma'] / $item['cantidad'], 2);
            $nivel = ReglasCalidad::nivelDe($prom, $v);
            $asesoresOrdenados[] = [
                'asesor'    => $item['asesor'],
                'cantidad'  => $item['cantidad'],
                'promedio'  => $prom,
                'nivel'     => $nivel,
                'nivel_css' => ReglasCalidad::cssNivel($nivel),
            ];
        }
        usort($asesoresOrdenados, fn($x, $y) => $x['promedio'] <=> $y['promedio']);

        return [
            'total'          => $total,
            'promedio'       => $total > 0 ? round($sumaScore / $total, 2) : 0.0,
            'criticas'       => $criticas,
            'porcentajeBajo' => (int)round(($bajo85 * 100) / $n),
            'porNivel'       => $conteoNivel,
            'porEtapa'       => $etapasOrdenadas,
            'porAsesor'      => $asesoresOrdenados,
        ];
    }

    public function construirCsv(array $auditorias): string
    {
        $etapas = Catalogo::version(Catalogo::VERSION_ACTIVA)['etapas'];
        $estTxt = ['NO_APLICA' => 'No aplica', 'PENDIENTE' => 'Pendiente', 'REALIZADO' => 'Realizado'];
        $rspTxt = ['c' => 'C', 'p' => 'P', 'n' => 'N'];

        $num = static function (float $val, int $dec): string {
            $t = number_format($val, $dec, '.', '');
            if (str_contains($t, '.')) {
                $t = rtrim(rtrim($t, '0'), '.');
            }
            return str_replace('.', ',', $t);
        };

        $txt = static function (?string $val): string {
            $s = $val ?? '';
            return ($s !== '' && str_contains("=+-@\t\r", $s[0])) ? "'" . $s : $s;
        };

        $filaCsv = static function (array $campos): string {
            $escapados = array_map(fn($c) => '"' . str_replace('"', '""', (string)($c ?? '')) . '"', $campos);
            return implode(';', $escapados) . "\r\n";
        };

        $cab = ['ID', 'Versión matriz', 'Origen', 'Fecha', 'Auditor', 'Asesor', 'Cuenta', 'Tipo', 'Puntaje', 'Nivel'];
        foreach ($etapas as $e) {
            $cab[] = sprintf('%02d %s (%%)', $e['numero'], $e['nombre']);
        }
        array_push(
            $cab,
            'Crítico info incorrecta', 'Crítico sin aceptación', 'Detalle crítico',
            'Hallazgos', 'Fortalezas', 'Compromiso', 'Responsable', 'Nueva revisión',
            'Estado seguimiento', 'Fecha seguimiento real', 'Resultado seguimiento',
            'Observación seguimiento', 'Respuestas por criterio', 'Observaciones por etapa',
            'Registrado'
        );

        $out = "\xEF\xBB\xBF" . $filaCsv($cab);

        foreach ($auditorias as $a) {
            $ultimoRealizado = null;
            foreach (array_reverse($a['seguimientos']) as $s) {
                if ($s['estado'] === 'REALIZADO') {
                    $ultimoRealizado = $s;
                    break;
                }
            }

            $respParts = [];
            foreach ($a['items'] as $k => $v) {
                $respParts[] = "{$k}=" . ($rspTxt[$v] ?? $v);
            }
            $obsParts = [];
            foreach ($a['obs'] as $k => $v) {
                $obsParts[] = "{$k}: {$v}";
            }

            $row = [
                $a['id'],
                $a['version_codigo'],
                $a['origen'] === 'HISTORICO' ? 'Histórico' : 'Aplicación',
                $a['fecha'],
                $txt($a['auditor']),
                $txt($a['asesor']),
                $txt($a['numero_cuenta']),
                $txt($a['tipo_escucha']),
                $num((float)$a['puntaje_total'], 2),
                $a['nivel'],
            ];

            foreach ($etapas as $e) {
                $pct   = $a['etapas_pct'][$e['codigo']] ?? null;
                $row[] = $pct !== null ? $num((float)$pct, 1) : '';
            }

            array_push(
                $row,
                $a['crit_info'] ? 'Sí' : 'No',
                $a['crit_acep'] ? 'Sí' : 'No',
                $txt($a['detalle_critico']),
                $txt($a['hallazgos']),
                $txt($a['fortalezas']),
                $txt($a['compromiso']),
                $txt($a['responsable_seguimiento']),
                $a['fecha_revision'] ?? '',
                $estTxt[$a['estado_seguimiento']] ?? $a['estado_seguimiento'],
                $ultimoRealizado['fecha_seguimiento'] ?? '',
                $txt($ultimoRealizado['resultado'] ?? ''),
                $txt($ultimoRealizado['observacion'] ?? ''),
                implode(' | ', $respParts),
                $txt(implode(' | ', $obsParts)),
                $a['creado_en']
            );

            $out .= $filaCsv($row);
        }

        return $out;
    }
}