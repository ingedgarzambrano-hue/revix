<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Controllers\Cron\MetaAds as CronMetaAds;
use App\Controllers\Cron\GoogleAds as CronGoogleAds;

class Marketing extends BaseController
{
    public function index()
    {
        $data['page_title'] = "Dashboard Marketing";
        return view('Reportes/marketing', $data);
    }

    public function googleAuth()
    {
        $session   = \Config\Services::session();
        $campanaId = (int)$session->get('user_idproyecto');
        $db        = \Config\Database::connect();

        $cuenta = $db->table('google_accounts')
            ->where('activo', 1)
            ->groupStart()
                ->where('id_campana', $campanaId)
                ->orWhere('id_campana', 0)
            ->groupEnd()
            ->orderBy('id_campana', 'DESC')
            ->get()
            ->getRowArray();

        if (!$cuenta) {
            $cuenta = $db->table('google_accounts')->where('activo', 1)->get()->getRowArray();
        }

        $clientId    = trim(!empty($cuenta['client_id']) ? $cuenta['client_id'] : env('GOOGLE_ADS_CLIENT_ID'));
        $redirectUri = base_url('marketing/googleCallback');

        $params = http_build_query([
            'client_id'              => $clientId,
            'redirect_uri'           => $redirectUri,
            'response_type'          => 'code',
            'scope'                  => 'https://www.googleapis.com/auth/adwords',
            'access_type'            => 'offline', // Obligatorio para recibir refresh_token
            'prompt'                 => 'consent', // Fuerza a Google a emitir un refresh_token nuevo siempre
            'include_granted_scopes' => 'true',
        ]);

        return redirect()->to('https://accounts.google.com/o/oauth2/v2/auth?' . $params);
    }

    public function googleCallback()
    {
        $code  = $this->request->getGet('code');
        $error = $this->request->getGet('error');

        if (!empty($error) || empty($code)) {
            return redirect()->to(base_url('marketing'))
                ->with('error', 'Autorización cancelada o fallida: ' . ($error ?? 'sin código'));
        }

        $session   = \Config\Services::session();
        $campanaId = (int)$session->get('user_idproyecto');
        $db        = \Config\Database::connect();

        $cuenta = $db->table('google_accounts')
            ->where('activo', 1)
            ->groupStart()
                ->where('id_campana', $campanaId)
                ->orWhere('id_campana', 0)
            ->groupEnd()
            ->orderBy('id_campana', 'DESC')
            ->get()
            ->getRowArray();

        if (!$cuenta) {
            $cuenta = $db->table('google_accounts')->where('activo', 1)->get()->getRowArray();
        }

        $clientId     = trim(!empty($cuenta['client_id']) ? $cuenta['client_id'] : env('GOOGLE_ADS_CLIENT_ID'));
        $clientSecret = trim(!empty($cuenta['client_secret']) ? $cuenta['client_secret'] : env('GOOGLE_ADS_CLIENT_SECRET'));
        $redirectUri  = base_url('marketing/googleCallback');

        $client   = \Config\Services::curlrequest();
        $response = $client->request('POST', 'https://oauth2.googleapis.com/token', [
            'form_params' => [
                'code'          => $code,
                'client_id'     => $clientId,
                'client_secret' => $clientSecret,
                'redirect_uri'  => $redirectUri,
                'grant_type'    => 'authorization_code',
            ],
            'http_errors' => false,
        ]);

        $body = json_decode($response->getBody(), true);

        if ($response->getStatusCode() !== 200 || empty($body['access_token'])) {
            $msg = $body['error_description'] ?? $body['error'] ?? 'Error intercambiando código OAuth';
            return redirect()->to(base_url('marketing'))
                ->with('error', 'Error Google OAuth: ' . $msg);
        }

        $updateData = [
            'access_token' => $body['access_token'],
        ];

        if (!empty($body['refresh_token'])) {
            $updateData['refresh_token'] = $body['refresh_token'];
        }

        // Actualiza las cuentas activas que comparten el mismo client_id / MCC
        $builder = $db->table('google_accounts')->where('activo', 1);
        if (!empty($cuenta['client_id'])) {
            $builder->where('client_id', $cuenta['client_id']);
        }
        $builder->update($updateData);

        return redirect()->to(base_url('marketing'))
            ->with('success', 'Token de Google Ads renovado y guardado correctamente.');
    }

    public function sincronizarAds()
    {
        set_time_limit(300);
        $integrador = $this->request->getPost('integrador') ?? 'Todos';
        $errores    = [];
        $totalRows  = 0;

        try {
            if ($integrador === 'Meta' || $integrador === 'Todos') {
                $cronMeta = new CronMetaAds();
                $cronMeta->initController($this->request, $this->response, $this->logger);
                $resMeta  = $cronMeta->sync(true);

                if ($resMeta instanceof \CodeIgniter\HTTP\ResponseInterface) {
                    $bodyMeta = json_decode($resMeta->getBody(), true);
                    if (empty($bodyMeta['status'])) {
                        $detalleMeta = !empty($bodyMeta['errores']) ? implode(' | ', $bodyMeta['errores']) : ($bodyMeta['message'] ?? 'Error al sincronizar Meta');
                        $errores[] = 'Meta: ' . $detalleMeta;
                    }
                    $totalRows += (int)($bodyMeta['rows'] ?? 0);
                }
            }

            if ($integrador === 'Google' || $integrador === 'Todos') {
                $cronGoogle = new CronGoogleAds();
                $cronGoogle->initController($this->request, $this->response, $this->logger);
                $resGoogle  = $cronGoogle->sync(true);

                if ($resGoogle instanceof \CodeIgniter\HTTP\ResponseInterface) {
                    $bodyGoogle = json_decode($resGoogle->getBody(), true);
                    if (empty($bodyGoogle['status'])) {
                        $detalleGoogle = !empty($bodyGoogle['errores']) ? implode(' | ', $bodyGoogle['errores']) : ($bodyGoogle['message'] ?? 'Error al sincronizar Google');
                        $errores[] = 'Google: ' . $detalleGoogle;
                    }
                    $totalRows += (int)($bodyGoogle['rows'] ?? 0);
                }
            }

            return $this->response->setJSON([
                'status'  => empty($errores),
                'message' => empty($errores)
                    ? "Datos de {$integrador} actualizados correctamente"
                    : "Actualizado con observaciones",
                'rows'    => $totalRows,
                'errores' => $errores
            ]);
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'status'  => false,
                'message' => $e->getMessage()
            ]);
        }
    }

    public function kpispend()
    {
        $session    = \Config\Services::session();
        $campanaId  = (int)$session->get('user_idproyecto');
        $fechaIni   = $this->request->getPost('fechaInicio');
        $fechaFin   = $this->request->getPost('fechaFin');
        $id_reporte = (int)$this->request->getPost('id_reporte');
        $integrador = $this->request->getPost('integrador') ?? 'Todos';

        $metaData   = [];
        $googleData = [];

        if ($integrador === 'Meta' || $integrador === 'Todos') {
            $metaData = $this->callStoredProcedure("CALL sp_kpi_spend(?, ?, ?, ?)", [$id_reporte, $fechaIni, $fechaFin, $campanaId]);
        }

        if ($integrador === 'Google' || $integrador === 'Todos') {
            $googleData = $this->getGoogleSpend($id_reporte, $fechaIni, $fechaFin, $campanaId);
        }

        if ($integrador === 'Meta') {
            foreach ($metaData as &$m) {
                $m['meta_spend']   = (float)($m['spend'] ?? 0);
                $m['google_spend'] = 0;
                $m['meta_leads']   = (float)($m['leads'] ?? 0);
                $m['google_leads'] = 0;
            }
            return $this->response->setJSON($metaData);
        }

        if ($integrador === 'Google') {
            foreach ($googleData as &$g) {
                $g['meta_spend']   = 0;
                $g['google_spend'] = (float)($g['spend'] ?? 0);
                $g['meta_leads']   = 0;
                $g['google_leads'] = (float)($g['leads'] ?? 0);
            }
            return $this->response->setJSON($googleData);
        }

        $merged = [];
        foreach ($metaData as $row) {
            $f = $row['fecha'];
            if (!isset($merged[$f])) {
                $merged[$f] = [
                    'fecha'        => $f,
                    'spend'        => 0,
                    'leads'        => 0,
                    'meta_spend'   => 0,
                    'google_spend' => 0,
                    'meta_leads'   => 0,
                    'google_leads' => 0,
                ];
            }
            $s = (float)($row['spend'] ?? 0);
            $l = (float)($row['leads'] ?? 0);
            $merged[$f]['spend']      += $s;
            $merged[$f]['leads']      += $l;
            $merged[$f]['meta_spend'] += $s;
            $merged[$f]['meta_leads'] += $l;
        }

        foreach ($googleData as $row) {
            $f = $row['fecha'];
            if (!isset($merged[$f])) {
                $merged[$f] = [
                    'fecha'        => $f,
                    'spend'        => 0,
                    'leads'        => 0,
                    'meta_spend'   => 0,
                    'google_spend' => 0,
                    'meta_leads'   => 0,
                    'google_leads' => 0,
                ];
            }
            $s = (float)($row['spend'] ?? 0);
            $l = (float)($row['leads'] ?? 0);
            $merged[$f]['spend']        += $s;
            $merged[$f]['leads']        += $l;
            $merged[$f]['google_spend'] += $s;
            $merged[$f]['google_leads'] += $l;
        }

        ksort($merged);
        return $this->response->setJSON(array_values($merged));
    }

    public function kpiLinea()
    {
        $session    = \Config\Services::session();
        $campanaId  = (int)$session->get('user_idproyecto');
        $fechaIni   = $this->request->getPost('fechaInicio');
        $fechaFin   = $this->request->getPost('fechaFin');
        $id_reporte = (int)$this->request->getPost('id_reporte');
        $integrador = $this->request->getPost('integrador') ?? 'Todos';

        $metaData   = [];
        $googleData = [];

        if ($integrador === 'Meta' || $integrador === 'Todos') {
            $metaData = $this->callStoredProcedure("CALL sp_kpi_linea(?, ?, ?, ?)", [$id_reporte, $fechaIni, $fechaFin, $campanaId]);
        }

        if ($integrador === 'Google' || $integrador === 'Todos') {
            $googleData = $this->getGoogleLinea($id_reporte, $fechaIni, $fechaFin, $campanaId);
        }

        if ($integrador === 'Meta') {
            foreach ($metaData as &$m) {
                $m['meta_impr']     = (float)($m['impressions'] ?? 0);
                $m['google_impr']   = 0;
                $m['meta_clicks']   = (float)($m['clics_enlace'] ?? 0);
                $m['google_clicks'] = 0;
                $m['meta_leads']    = (float)($m['leads'] ?? 0);
                $m['google_leads']  = 0;
            }
            return $this->response->setJSON($metaData);
        }

        if ($integrador === 'Google') {
            foreach ($googleData as &$g) {
                $g['meta_impr']     = 0;
                $g['google_impr']   = (float)($g['impressions'] ?? 0);
                $g['meta_clicks']   = 0;
                $g['google_clicks'] = (float)($g['clics_enlace'] ?? 0);
                $g['meta_leads']    = 0;
                $g['google_leads']  = (float)($g['leads'] ?? 0);
            }
            return $this->response->setJSON($googleData);
        }

        $merged = [];
        foreach ($metaData as $row) {
            $f = $row['fecha'];
            if (!isset($merged[$f])) {
                $merged[$f] = [
                    'fecha'              => $f,
                    'impressions'        => 0,
                    'reach'              => 0,
                    'frequency'          => 0,
                    'leads'              => 0,
                    'clics_enlace'       => 0,
                    'costo_conversacion' => 0,
                    'meta_impr'          => 0,
                    'google_impr'        => 0,
                    'meta_clicks'        => 0,
                    'google_clicks'      => 0,
                    'meta_leads'         => 0,
                    'google_leads'       => 0,
                ];
            }
            $impr   = (float)($row['impressions'] ?? 0);
            $reach  = (float)($row['reach'] ?? 0);
            $leads  = (float)($row['leads'] ?? 0);
            $clicks = (float)($row['clics_enlace'] ?? 0);

            $merged[$f]['impressions']  += $impr;
            $merged[$f]['reach']        += $reach;
            $merged[$f]['leads']        += $leads;
            $merged[$f]['clics_enlace'] += $clicks;
            $merged[$f]['meta_impr']    += $impr;
            $merged[$f]['meta_clicks']  += $clicks;
            $merged[$f]['meta_leads']   += $leads;
        }

        foreach ($googleData as $row) {
            $f = $row['fecha'];
            if (!isset($merged[$f])) {
                $merged[$f] = [
                    'fecha'              => $f,
                    'impressions'        => 0,
                    'reach'              => 0,
                    'frequency'          => 0,
                    'leads'              => 0,
                    'clics_enlace'       => 0,
                    'costo_conversacion' => 0,
                    'meta_impr'          => 0,
                    'google_impr'        => 0,
                    'meta_clicks'        => 0,
                    'google_clicks'      => 0,
                    'meta_leads'         => 0,
                    'google_leads'       => 0,
                ];
            }
            $impr   = (float)($row['impressions'] ?? 0);
            $leads  = (float)($row['leads'] ?? 0);
            $clicks = (float)($row['clics_enlace'] ?? 0);

            $merged[$f]['impressions']   += $impr;
            $merged[$f]['leads']         += $leads;
            $merged[$f]['clics_enlace']  += $clicks;
            $merged[$f]['google_impr']   += $impr;
            $merged[$f]['google_clicks'] += $clicks;
            $merged[$f]['google_leads']  += $leads;
        }

        foreach ($merged as &$m) {
            $m['frequency'] = $m['reach'] > 0 ? round($m['impressions'] / $m['reach'], 2) : 0;
        }

        ksort($merged);
        return $this->response->setJSON(array_values($merged));
    }

    public function conversion()
    {
        try {
            $session    = \Config\Services::session();
            $campanaId  = (int)$session->get('user_idproyecto');
            $fechaIni   = $this->request->getPost('fechaInicio');
            $fechaFin   = $this->request->getPost('fechaFin');
            $id_reporte = (int)$this->request->getPost('id_reporte');
            $integrador = $this->request->getPost('integrador') ?? 'Todos';

            $metaLeads = ($integrador === 'Meta' || $integrador === 'Todos')
                ? $this->callStoredProcedure("CALL sp_kpi_conversion(?, ?, ?, ?)", [$id_reporte, $fechaIni, $fechaFin, $campanaId])
                : [];

            $googleLeads = ($integrador === 'Google' || $integrador === 'Todos')
                ? $this->getGoogleConversion($id_reporte, $fechaIni, $fechaFin, $campanaId)
                : [];

            $resultados2 = $this->callStoredProcedure("CALL sp_kpi_leads_ventas(?, ?, ?, ?)", [$id_reporte, $fechaIni, $fechaFin, $campanaId]);
            $resultados3 = $this->callStoredProcedure("CALL sp_kpi_ventas_total(?, ?, ?, ?)", [$id_reporte, $fechaIni, $fechaFin, $campanaId]);

            $merged = [];

            foreach ($metaLeads as $row) {
                $f = $row['fecha'];
                if (!isset($merged[$f])) {
                    $merged[$f] = [
                        'fecha'                           => $f,
                        'spend'                           => 0,
                        'conversacion_mensajes_iniciados' => 0,
                        'meta_spend'                      => 0,
                        'google_spend'                    => 0,
                        'meta_leads'                      => 0,
                        'google_leads'                    => 0,
                        'Clicks'                          => 0,
                        'Leads'                           => 0,
                        'CPL'                             => 0
                    ];
                }
                $s = (float)($row['spend'] ?? 0);
                $l = (float)($row['conversacion_mensajes_iniciados'] ?? 0);

                $merged[$f]['spend']                           += $s;
                $merged[$f]['conversacion_mensajes_iniciados'] += $l;
                $merged[$f]['meta_spend']                      += $s;
                $merged[$f]['meta_leads']                      += $l;
            }

            foreach ($googleLeads as $row) {
                $f = $row['fecha'];
                if (!isset($merged[$f])) {
                    $merged[$f] = [
                        'fecha'                           => $f,
                        'spend'                           => 0,
                        'conversacion_mensajes_iniciados' => 0,
                        'meta_spend'                      => 0,
                        'google_spend'                    => 0,
                        'meta_leads'                      => 0,
                        'google_leads'                    => 0,
                        'Clicks'                          => 0,
                        'Leads'                           => 0,
                        'CPL'                             => 0
                    ];
                }
                $s = (float)($row['spend'] ?? 0);
                $l = (float)($row['conversacion_mensajes_iniciados'] ?? 0);

                $merged[$f]['spend']                           += $s;
                $merged[$f]['conversacion_mensajes_iniciados'] += $l;
                $merged[$f]['google_spend']                    += $s;
                $merged[$f]['google_leads']                    += $l;
            }

            foreach ($merged as &$m) {
                $m['CPL'] = $m['conversacion_mensajes_iniciados'] > 0
                    ? round($m['spend'] / $m['conversacion_mensajes_iniciados'], 0)
                    : 0;
            }

            ksort($merged);
            $leadsFinal = array_values($merged);

            return $this->response->setJSON([
                'status' => true,
                'data'   => [
                    'leads'  => $leadsFinal,
                    'ventas' => $resultados2,
                    'total'  => $resultados3
                ]
            ]);
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'status'  => false,
                'mensaje' => $e->getMessage()
            ]);
        }
    }

    public function kpiGenero()
    {
        $session    = \Config\Services::session();
        $campanaId  = (int)$session->get('user_idproyecto');
        $fechaIni   = $this->request->getPost('fechaInicio');
        $fechaFin   = $this->request->getPost('fechaFin');
        $integrador = $this->request->getPost('integrador') ?? 'Todos';

        $meta   = ($integrador === 'Meta' || $integrador === 'Todos')
            ? $this->callStoredProcedure("CALL sp_kpi_genero(?, ?, ?)", [$fechaIni, $fechaFin, $campanaId])
            : [];
        $google = ($integrador === 'Google' || $integrador === 'Todos')
            ? $this->getGoogleSegmento('sexo', $fechaIni, $fechaFin, $campanaId)
            : [];

        return $this->response->setJSON($this->mergeDimension($meta, $google, 'sexo', false));
    }

    public function RankingEdad()
    {
        $session    = \Config\Services::session();
        $campanaId  = (int)$session->get('user_idproyecto');
        $fechaIni   = $this->request->getPost('fechaInicio');
        $fechaFin   = $this->request->getPost('fechaFin');
        $integrador = $this->request->getPost('integrador') ?? 'Todos';

        $meta   = ($integrador === 'Meta' || $integrador === 'Todos')
            ? $this->callStoredProcedure("CALL sp_kpi_edad(?, ?, ?)", [$fechaIni, $fechaFin, $campanaId])
            : [];
        $google = ($integrador === 'Google' || $integrador === 'Todos')
            ? $this->getGoogleSegmento('edad', $fechaIni, $fechaFin, $campanaId)
            : [];

        return $this->response->setJSON($this->mergeDimension($meta, $google, 'edad', false));
    }

    public function kpiPlataforma()
    {
        $session    = \Config\Services::session();
        $campanaId  = (int)$session->get('user_idproyecto');
        $fechaIni   = $this->request->getPost('fechaInicio');
        $fechaFin   = $this->request->getPost('fechaFin');
        $integrador = $this->request->getPost('integrador') ?? 'Todos';

        $meta   = ($integrador === 'Meta' || $integrador === 'Todos')
            ? $this->callStoredProcedure("CALL sp_kpi_plataforma(?, ?, ?)", [$fechaIni, $fechaFin, $campanaId])
            : [];
        $google = ($integrador === 'Google' || $integrador === 'Todos')
            ? $this->getGooglePlataforma($fechaIni, $fechaFin, $campanaId)
            : [];

        return $this->response->setJSON($this->mergeDimension($meta, $google, 'plataforma', $integrador === 'Todos'));
    }

    // =========================================================================
    // HELPERS PRIVADOS
    // =========================================================================

    private function callStoredProcedure(string $sql, array $params): array
    {
        $db    = \Config\Database::connect();
        $query = $db->query($sql, $params);
        $rows  = $query->getResultArray();
        $query->freeResult();

        while ($db->connID->more_results()) {
            $db->connID->next_result();
        }

        return $rows;
    }

    private function getPeriodExpression(int $idReporte): string
    {
        return match ($idReporte) {
            2       => "DATE_FORMAT(fecha, '%Y-%m')",
            3       => "DATE_FORMAT(DATE_SUB(fecha, INTERVAL WEEKDAY(fecha) DAY), '%Y-%m-%d')",
            4       => "DATE_FORMAT(fecha, '%H:00')",
            default => "DATE_FORMAT(fecha, '%Y-%m-%d')",
        };
    }

    private function getGoogleSpend(int $idReporte, string $fechaIni, string $fechaFin, int $campanaId): array
    {
        $db     = \Config\Database::connect();
        $period = $this->getPeriodExpression($idReporte);

        return $db->query("
            SELECT
                {$period} AS fecha,
                SUM(spend) AS spend,
                SUM(conversacion_mensajes_iniciados) AS leads
            FROM google_ads_insights
            WHERE fecha BETWEEN ? AND ?
              AND id_campana = ?
            GROUP BY {$period}
            ORDER BY fecha ASC
        ", [$fechaIni, $fechaFin, $campanaId])->getResultArray();
    }

    private function getGoogleLinea(int $idReporte, string $fechaIni, string $fechaFin, int $campanaId): array
    {
        $db     = \Config\Database::connect();
        $period = $this->getPeriodExpression($idReporte);

        return $db->query("
            SELECT
                {$period} AS fecha,
                SUM(impressions) AS impressions,
                0 AS reach,
                0 AS frequency,
                SUM(conversacion_mensajes_iniciados) AS leads,
                SUM(clics_enlace) AS clics_enlace,
                IF(SUM(conversacion_mensajes_iniciados) > 0, SUM(spend) / SUM(conversacion_mensajes_iniciados), 0) AS costo_conversacion
            FROM google_ads_insights
            WHERE fecha BETWEEN ? AND ?
              AND id_campana = ?
            GROUP BY {$period}
            ORDER BY fecha ASC
        ", [$fechaIni, $fechaFin, $campanaId])->getResultArray();
    }

    private function getGoogleConversion(int $idReporte, string $fechaIni, string $fechaFin, int $campanaId): array
    {
        $db     = \Config\Database::connect();
        $period = $this->getPeriodExpression($idReporte);

        return $db->query("
            SELECT
                {$period} AS fecha,
                SUM(spend) AS spend,
                SUM(conversacion_mensajes_iniciados) AS conversacion_mensajes_iniciados,
                0 AS Clicks,
                IF(SUM(clics_enlace) > 0, (SUM(conversacion_mensajes_iniciados) / SUM(clics_enlace)) * 100, 0) AS Leads,
                IF(SUM(conversacion_mensajes_iniciados) > 0, SUM(spend) / SUM(conversacion_mensajes_iniciados), 0) AS CPL
            FROM google_ads_insights
            WHERE fecha BETWEEN ? AND ?
              AND id_campana = ?
            GROUP BY {$period}
            ORDER BY fecha ASC
        ", [$fechaIni, $fechaFin, $campanaId])->getResultArray();
    }

    private function getGoogleSegmento(string $campo, string $fechaIni, string $fechaFin, int $campanaId): array
    {
        $db = \Config\Database::connect();
        return $db->query("
            SELECT
                {$campo},
                SUM(conversacion_mensajes_iniciados) AS leads,
                SUM(spend) AS spend,
                IF(SUM(conversacion_mensajes_iniciados) > 0, SUM(spend) / SUM(conversacion_mensajes_iniciados), 0) AS cpl
            FROM google_ads_insights_details
            WHERE fecha BETWEEN ? AND ?
              AND id_campana = ?
              AND {$campo} <> 'Todos'
            GROUP BY {$campo}
            ORDER BY leads DESC
        ", [$fechaIni, $fechaFin, $campanaId])->getResultArray();
    }

    private function getGooglePlataforma(string $fechaIni, string $fechaFin, int $campanaId): array
    {
        $db = \Config\Database::connect();
        return $db->query("
            SELECT
                plataforma,
                SUM(conversacion_mensajes_iniciados) AS leads,
                SUM(spend) AS spend,
                IF(SUM(conversacion_mensajes_iniciados) > 0, SUM(spend) / SUM(conversacion_mensajes_iniciados), 0) AS cpl
            FROM google_ads_insights_networks
            WHERE fecha BETWEEN ? AND ?
              AND id_campana = ?
            GROUP BY plataforma
            ORDER BY leads DESC
        ", [$fechaIni, $fechaFin, $campanaId])->getResultArray();
    }

    private function mergeDimension(array $metaRows, array $googleRows, string $keyField, bool $prefixSource = false): array
    {
        $grouped = [];

        foreach ($metaRows as $row) {
            $rawKey = $row[$keyField] ?? 'Desconocido';
            $key    = $prefixSource ? "Meta - {$rawKey}" : $rawKey;

            if (!isset($grouped[$key])) {
                $grouped[$key] = [
                    $keyField      => $key,
                    'origen'       => 'Meta',
                    'leads'        => 0,
                    'spend'        => 0,
                    'cpl'          => 0,
                    'meta_leads'   => 0,
                    'google_leads' => 0,
                    'meta_spend'   => 0,
                    'google_spend' => 0,
                ];
            }
            $l = (float)($row['leads'] ?? 0);
            $s = (float)($row['spend'] ?? 0);
            $grouped[$key]['leads']      += $l;
            $grouped[$key]['spend']      += $s;
            $grouped[$key]['meta_leads'] += $l;
            $grouped[$key]['meta_spend'] += $s;
        }

        foreach ($googleRows as $row) {
            $rawKey = $row[$keyField] ?? 'Desconocido';
            $key    = $prefixSource ? "Google - {$rawKey}" : $rawKey;

            if (!isset($grouped[$key])) {
                $grouped[$key] = [
                    $keyField      => $key,
                    'origen'       => 'Google',
                    'leads'        => 0,
                    'spend'        => 0,
                    'cpl'          => 0,
                    'meta_leads'   => 0,
                    'google_leads' => 0,
                    'meta_spend'   => 0,
                    'google_spend' => 0,
                ];
            } else {
                $grouped[$key]['origen'] = 'Meta + Google';
            }
            $l = (float)($row['leads'] ?? 0);
            $s = (float)($row['spend'] ?? 0);
            $grouped[$key]['leads']        += $l;
            $grouped[$key]['spend']        += $s;
            $grouped[$key]['google_leads'] += $l;
            $grouped[$key]['google_spend'] += $s;
        }

        foreach ($grouped as &$g) {
            $g['cpl'] = $g['leads'] > 0 ? round($g['spend'] / $g['leads'], 0) : 0;
        }

        usort($grouped, fn($a, $b) => $b['leads'] <=> $a['leads']);
        return array_values($grouped);
    }
}