<?php

namespace App\Libraries\Calidad;

use RuntimeException;

final class Catalogo
{
    public const MAX_TEXTO  = 10000;
    public const MAX_CORTO  = 150;
    public const MAX_CUENTA = 80;

    public const VERSION_ACTIVA = 'v2';

    public const CONTROL_INFO       = 'INFO_INCORRECTA';
    public const CONTROL_ACEPTACION = 'SIN_ACEPTACION';

    public const TIPOS_ESCUCHA = ['Llamada en vivo', 'Grabación de llamada', 'Venta registrada'];
    public const RESPONSABLES  = ['Team', 'Formación'];

    public static function opciones(): array
    {
        return [
            'c' => ['codigo' => 'c', 'nombre' => 'Cumple',              'factor' => new Fraccion(1, 1)],
            'p' => ['codigo' => 'p', 'nombre' => 'Cumple parcialmente', 'factor' => new Fraccion(4, 5)],
            'n' => ['codigo' => 'n', 'nombre' => 'No cumple',           'factor' => new Fraccion(0, 1)],
        ];
    }

    public static function niveles(): array
    {
        return [
            ['orden' => 1, 'nombre' => 'Excelente',     'minimo' => 95, 'css' => 'exc', 'badge' => 'success'],
            ['orden' => 2, 'nombre' => 'Bueno',         'minimo' => 90, 'css' => 'bue', 'badge' => 'info'],
            ['orden' => 3, 'nombre' => 'En desarrollo', 'minimo' => 85, 'css' => 'des', 'badge' => 'warning'],
            ['orden' => 4, 'nombre' => 'Bajo',          'minimo' => 80, 'css' => 'baj', 'badge' => 'orange'],
            ['orden' => 5, 'nombre' => 'Crítico',       'minimo' => 0,  'css' => 'cri', 'badge' => 'danger'],
        ];
    }

    public static function version(string $codigo = self::VERSION_ACTIVA): array
    {
        $persistenciaRegla = 'No se debe insistir ante una negativa definitiva o cuando el cliente solicita terminar la comunicación.';
        $persistenciaItems = [
            ['codigo' => 'e7a', 'nombre' => 'Intento 1 · Presentar', 'descripcion' => 'Relaciona la oferta con la necesidad del cliente.'],
            ['codigo' => 'e7b', 'nombre' => 'Intento 2 · Resolver',  'descripcion' => 'Atiende la objeción y presenta una alternativa o argumento adicional.'],
            ['codigo' => 'e7c', 'nombre' => 'Intento 3 · Concretar', 'descripcion' => 'Refuerza el valor y busca una decisión comercial.'],
        ];

        $versiones = [
            'v1' => [
                'codigo'      => 'v1',
                'nombre'      => 'Matriz original · 14 criterios',
                'descripcion' => 'Versión histórica de 14 criterios.',
                'activa'      => false,
                'etapas'      => [
                    ['codigo' => 'e1',  'numero' => 1,  'nombre' => 'Inicio de gestión',      'peso' => 8,  'grupo' => 'Preparar y conducir',   'descripcion' => 'Inicio profesional de la llamada.', 'regla' => null, 'items' => []],
                    ['codigo' => 'e2',  'numero' => 2,  'nombre' => 'Guiones y validaciones', 'peso' => 10, 'grupo' => 'Preparar y conducir',   'descripcion' => 'Lectura de los guiones obligatorios. Toda omisión se registra en este criterio.', 'regla' => null, 'items' => []],
                    ['codigo' => 'e3',  'numero' => 3,  'nombre' => 'Datos de contacto',      'peso' => 5,  'grupo' => 'Preparar y conducir',   'descripcion' => 'Validación de dos teléfonos de contacto.', 'regla' => null, 'items' => []],
                    ['codigo' => 'e4',  'numero' => 4,  'nombre' => 'Estructura de llamada',  'peso' => 5,  'grupo' => 'Preparar y conducir',   'descripcion' => 'Conversación ordenada, con secuencia comercial clara.', 'regla' => null, 'items' => []],
                    ['codigo' => 'e5',  'numero' => 5,  'nombre' => 'Perfilamiento',          'peso' => 10, 'grupo' => 'Entender y convertir',  'descripcion' => 'Perfilamiento de las necesidades del cliente.', 'regla' => null, 'items' => []],
                    ['codigo' => 'e6',  'numero' => 6,  'nombre' => 'Argumentación',          'peso' => 10, 'grupo' => 'Entender y convertir',  'descripcion' => 'Argumentación pertinente y manejo de objeciones.', 'regla' => null, 'items' => []],
                    ['codigo' => 'e7',  'numero' => 7,  'nombre' => 'Persistencia',           'peso' => 9,  'grupo' => 'Entender y convertir',  'descripcion' => 'Tres intentos de 3% cada uno. Persistencia comercial y respetuosa.', 'regla' => $persistenciaRegla, 'items' => $persistenciaItems],
                    ['codigo' => 'e8',  'numero' => 8,  'nombre' => 'Cierre comercial',       'peso' => 10, 'grupo' => 'Entender y convertir',  'descripcion' => 'Cierre informado: el cliente comprende y acepta lo contratado.', 'regla' => null, 'items' => []],
                    ['codigo' => 'e9',  'numero' => 9,  'nombre' => 'Resumen de servicios',   'peso' => 8,  'grupo' => 'Confirmar y acompañar', 'descripcion' => 'Resumen comercial de lo contratado. Su ausencia impacta directamente este 8%.', 'regla' => null, 'items' => []],
                    ['codigo' => 'e10', 'numero' => 10, 'nombre' => 'Guion OTT',              'peso' => 8,  'grupo' => 'Confirmar y acompañar', 'descripcion' => 'Lectura del guion OTT.', 'regla' => null, 'items' => []],
                    ['codigo' => 'e11', 'numero' => 11, 'nombre' => 'Acompañamiento OTT',     'peso' => 9,  'grupo' => 'Confirmar y acompañar', 'descripcion' => 'Leer el guion no es suficiente: explicar el procedimiento y verificar comprensión.', 'regla' => null, 'items' => []],
                    ['codigo' => 'e12', 'numero' => 12, 'nombre' => 'Seguimiento posventa',   'peso' => 8,  'grupo' => 'Confirmar y acompañar', 'descripcion' => 'Orientación sobre los pasos siguientes y seguimiento de la instalación.', 'regla' => null, 'items' => []],
                ],
            ],
            'v2' => [
                'codigo'      => 'v2',
                'nombre'      => 'Matriz actualizada · 17 criterios',
                'descripcion' => 'Versión vigente: Habeas Data (5%), Estructura (10%), Persistencia 3 intentos (10%), Resumen de servicios en 4 puntos (10%), Seguimiento posventa (5%).',
                'activa'      => true,
                'etapas'      => [
                    ['codigo' => 'e1',  'numero' => 1,  'nombre' => 'Inicio de gestión',      'peso' => 8,  'grupo' => 'Preparar y conducir',   'descripcion' => 'Inicio profesional de la llamada.', 'regla' => null, 'items' => []],
                    ['codigo' => 'e2',  'numero' => 2,  'nombre' => 'Guiones y validaciones', 'peso' => 5,  'grupo' => 'Preparar y conducir',   'descripcion' => 'Guion de Habeas Data: lectura del guion de autorización para el tratamiento de datos personales del cliente. Toda omisión de un guion obligatorio se registra en este criterio.', 'regla' => null, 'items' => []],
                    ['codigo' => 'e3',  'numero' => 3,  'nombre' => 'Datos de contacto',      'peso' => 5,  'grupo' => 'Preparar y conducir',   'descripcion' => 'Validación de dos teléfonos de contacto.', 'regla' => null, 'items' => []],
                    ['codigo' => 'e4',  'numero' => 4,  'nombre' => 'Estructura de llamada',  'peso' => 10, 'grupo' => 'Preparar y conducir',   'descripcion' => 'Conversación ordenada, con secuencia comercial clara.', 'regla' => null, 'items' => []],
                    ['codigo' => 'e5',  'numero' => 5,  'nombre' => 'Perfilamiento',          'peso' => 10, 'grupo' => 'Entender y convertir',  'descripcion' => 'Perfilamiento de las necesidades del cliente.', 'regla' => null, 'items' => []],
                    ['codigo' => 'e6',  'numero' => 6,  'nombre' => 'Argumentación',          'peso' => 10, 'grupo' => 'Entender y convertir',  'descripcion' => 'Argumentación pertinente y manejo de objeciones.', 'regla' => null, 'items' => []],
                    ['codigo' => 'e7',  'numero' => 7,  'nombre' => 'Persistencia',           'peso' => 10, 'grupo' => 'Entender y convertir',  'descripcion' => 'Tres intentos de igual peso (3,33% cada uno). Persistencia comercial y respetuosa.', 'regla' => $persistenciaRegla, 'items' => $persistenciaItems],
                    ['codigo' => 'e8',  'numero' => 8,  'nombre' => 'Cierre comercial',       'peso' => 10, 'grupo' => 'Entender y convertir',  'descripcion' => 'Cierre informado: el cliente comprende y acepta lo contratado.', 'regla' => null, 'items' => []],
                    ['codigo' => 'e9',  'numero' => 9,  'nombre' => 'Resumen de servicios',   'peso' => 10, 'grupo' => 'Confirmar y acompañar', 'descripcion' => 'Resumen comercial de la oferta contratada, en cuatro puntos de igual peso. Su ausencia impacta directamente este 10%.', 'regla' => null, 'items' => [
                        ['codigo' => 'e9a', 'nombre' => 'Oferta: qué incluye y tarifa', 'descripcion' => 'Explica los servicios que incluye la oferta y la tarifa a pagar.'],
                        ['codigo' => 'e9b', 'nombre' => 'Descuentos Claro vigentes',    'descripcion' => 'Informa los descuentos vigentes y su condición.'],
                        ['codigo' => 'e9c', 'nombre' => 'Agenda inmediata',             'descripcion' => 'Ofrece agendar la instalación de inmediato.'],
                        ['codigo' => 'e9d', 'nombre' => 'Cláusula de permanencia',      'descripcion' => 'Informa la cláusula de permanencia.'],
                    ]],
                    ['codigo' => 'e10', 'numero' => 10, 'nombre' => 'Guion OTT',              'peso' => 8,  'grupo' => 'Confirmar y acompañar', 'descripcion' => 'Lectura del guion OTT.', 'regla' => null, 'items' => []],
                    ['codigo' => 'e11', 'numero' => 11, 'nombre' => 'Acompañamiento OTT',     'peso' => 9,  'grupo' => 'Confirmar y acompañar', 'descripcion' => 'Leer el guion no es suficiente: explicar el procedimiento y verificar comprensión.', 'regla' => null, 'items' => []],
                    ['codigo' => 'e12', 'numero' => 12, 'nombre' => 'Seguimiento posventa',   'peso' => 5,  'grupo' => 'Confirmar y acompañar', 'descripcion' => 'Orientación sobre los pasos siguientes y seguimiento de la instalación.', 'regla' => null, 'items' => []],
                ],
            ],
        ];

        if (!isset($versiones[$codigo])) {
            throw new RuntimeException("Versión de matriz desconocida: {$codigo}");
        }

        $v         = $versiones[$codigo];
        $criterios = [];
        $orden     = 1;

        foreach ($v['etapas'] as $e) {
            $subItems = $e['items'];
            if (!empty($subItems)) {
                $divisor = count($subItems);
                foreach ($subItems as $it) {
                    $criterios[$it['codigo']] = [
                        'codigo'      => $it['codigo'],
                        'etapa'       => $e['codigo'],
                        'nombre'      => $it['nombre'],
                        'descripcion' => $it['descripcion'],
                        'orden'       => $orden++,
                        'peso'        => new Fraccion($e['peso'], $divisor),
                    ];
                }
            } else {
                $criterios[$e['codigo']] = [
                    'codigo'      => $e['codigo'],
                    'etapa'       => $e['codigo'],
                    'nombre'      => $e['nombre'],
                    'descripcion' => $e['descripcion'],
                    'orden'       => $orden++,
                    'peso'        => new Fraccion($e['peso'], 1),
                ];
            }
        }

        $v['criterios'] = $criterios;
        $v['opciones']  = self::opciones();
        $v['niveles']   = self::niveles();

        return $v;
    }

    /**
     * Obtiene la matriz activa de una campaña específica desde BD.
     * Devuelve null si la campaña aún no tiene una matriz configurada/activa.
     */
    public static function versionActivaCampana(int $campanaId): ?array
    {
        $db  = \Config\Database::connect();
        $row = $db->table('matriz_versiones')
            ->where('id_campana', $campanaId)
            ->where('activa', 1)
            ->orderBy('id', 'DESC')
            ->get()
            ->getRowArray();

        if (!$row) {
            return null;
        }

        return self::versionPorId((int)$row['id']);
    }

    /**
     * Construye cualquier versión de matriz por su ID de BD (ideal para auditorías históricas y formulario).
     */
    public static function versionPorId(int $versionId): array
    {
        $db  = \Config\Database::connect();
        $ver = $db->table('matriz_versiones')->where('id', $versionId)->get()->getRowArray();

        if (!$ver) {
            throw new RuntimeException("Versión de matriz ID {$versionId} no encontrada.");
        }

        $etapasDb = $db->table('matriz_etapas')
            ->where('version_id', $versionId)
            ->orderBy('numero', 'ASC')
            ->get()
            ->getResultArray();

        $criteriosDb = $db->table('matriz_criterios')
            ->where('version_id', $versionId)
            ->orderBy('orden', 'ASC')
            ->get()
            ->getResultArray();

        // Agrupar criterios por etapa
        $critsPorEtapa = [];
        foreach ($criteriosDb as $c) {
            $critsPorEtapa[$c['etapa_codigo']][] = $c;
        }

        $etapas    = [];
        $criterios = [];
        $orden     = 1;

        foreach ($etapasDb as $e) {
            $codEtapa  = $e['codigo'];
            $pesoEtapa = (int)round((float)$e['peso']);
            $listaCr   = $critsPorEtapa[$codEtapa] ?? [];
            $subItems  = [];

            // Si tiene más de 1 criterio o el código del criterio difiere del de la etapa, son sub-ítems
            $esMultiple = count($listaCr) > 1 || (count($listaCr) === 1 && $listaCr[0]['codigo'] !== $codEtapa);

            if ($esMultiple) {
                $divisor = max(count($listaCr), 1);
                foreach ($listaCr as $cr) {
                    $subItems[] = [
                        'codigo'      => $cr['codigo'],
                        'nombre'      => $cr['nombre'],
                        'descripcion' => $cr['descripcion'] ?? '',
                    ];
                    $criterios[$cr['codigo']] = [
                        'codigo'      => $cr['codigo'],
                        'etapa'       => $codEtapa,
                        'nombre'      => $cr['nombre'],
                        'descripcion' => $cr['descripcion'] ?? '',
                        'orden'       => $orden++,
                        'peso'        => new Fraccion($pesoEtapa, $divisor),
                    ];
                }
            } else {
                $cr = $listaCr[0] ?? null;
                $criterios[$codEtapa] = [
                    'codigo'      => $codEtapa,
                    'etapa'       => $codEtapa,
                    'nombre'      => $cr['nombre'] ?? $e['nombre'],
                    'descripcion' => $cr['descripcion'] ?? ($e['descripcion'] ?? ''),
                    'orden'       => $orden++,
                    'peso'        => new Fraccion($pesoEtapa, 1),
                ];
            }

            $etapas[] = [
                'id'          => (int)$e['id'],
                'codigo'      => $codEtapa,
                'numero'      => (int)$e['numero'],
                'nombre'      => $e['nombre'],
                'peso'        => $pesoEtapa,
                'grupo'       => $e['grupo'],
                'descripcion' => $e['descripcion'] ?? '',
                'regla'       => $e['regla'],
                'items'       => $subItems,
            ];
        }

        return [
            'id'          => (int)$ver['id'],
            'id_campana'  => (int)$ver['id_campana'],
            'codigo'      => $ver['codigo'],
            'nombre'      => $ver['nombre'],
            'descripcion' => $ver['descripcion'] ?? '',
            'activa'      => (bool)$ver['activa'],
            'etapas'      => $etapas,
            'criterios'   => $criterios,
            'opciones'    => self::opciones(),
            'niveles'     => self::niveles(),
        ];
    }
}