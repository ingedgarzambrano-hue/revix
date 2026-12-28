<?php

namespace App\Services;

class GoogleAdsService
{
    private $accessToken;
    private $refreshToken;
    private $clientId;
    private $clientSecret;
    private $customerId;
    private $loginCustomerId;
    private $developerToken;
    private $version;

    public function __construct(array $config = [])
    {
        $this->customerId      = trim(str_replace('-', '', !empty($config['customer_id']) ? $config['customer_id'] : env('GOOGLE_ADS_CUSTOMER_ID')));
        $this->loginCustomerId = trim(str_replace('-', '', !empty($config['login_customer_id']) ? $config['login_customer_id'] : env('GOOGLE_ADS_LOGIN_CUSTOMER_ID')));
        $this->developerToken  = trim(!empty($config['developer_token']) ? $config['developer_token'] : env('GOOGLE_ADS_DEVELOPER_TOKEN'));
        $this->clientId        = trim(!empty($config['client_id']) ? $config['client_id'] : env('GOOGLE_ADS_CLIENT_ID'));
        $this->clientSecret    = trim(!empty($config['client_secret']) ? $config['client_secret'] : env('GOOGLE_ADS_CLIENT_SECRET'));
        $this->refreshToken    = trim(!empty($config['refresh_token']) ? $config['refresh_token'] : env('GOOGLE_ADS_REFRESH_TOKEN'));
        $this->accessToken     = trim(!empty($config['access_token']) ? $config['access_token'] : env('GOOGLE_ADS_ACCESS_TOKEN'));
        $this->version         = trim(!empty($config['version']) ? $config['version'] : env('GOOGLE_ADS_VERSION'));
    }

    /**
     * Devuelve el access_token vigente (útil para actualizarlo en BD tras refrescar)
     */
    public function getAccessToken(): ?string
    {
        return $this->accessToken;
    }

    /**
     * Intercambia el refresh_token por un nuevo access_token válido por 1 hora
     */
    public function refreshAccessToken(): array
    {
        if (empty($this->refreshToken) || empty($this->clientId) || empty($this->clientSecret)) {
            return [
                'status'  => false,
                'message' => 'Faltan credenciales OAuth2 (client_id, client_secret o refresh_token) para renovar el token.'
            ];
        }

        try {
            $client = \Config\Services::curlrequest();

            $response = $client->request('POST', 'https://oauth2.googleapis.com/token', [
                'form_params' => [
                    'client_id'     => $this->clientId,
                    'client_secret' => $this->clientSecret,
                    'refresh_token' => $this->refreshToken,
                    'grant_type'    => 'refresh_token',
                ],
                'http_errors' => false
            ]);

            $body = json_decode($response->getBody(), true);

            if ($response->getStatusCode() !== 200 || empty($body['access_token'])) {
                return [
                    'status'  => false,
                    'message' => $body['error_description'] ?? $body['error'] ?? 'No se pudo renovar el access_token de Google.'
                ];
            }

            $this->accessToken = $body['access_token'];

            return [
                'status'       => true,
                'access_token' => $this->accessToken,
                'expires_in'   => $body['expires_in'] ?? 3600
            ];
        } catch (\Exception $e) {
            return [
                'status'  => false,
                'message' => 'Excepción renovando token OAuth2: ' . $e->getMessage()
            ];
        }
    }

    public function getInsights(?string $since = null, ?string $until = null)
    {
        $since = $since ?: date('Y-m-d', strtotime('-5 days'));
        $until = $until ?: date('Y-m-d');

        $query = "
            SELECT
                segments.date,
                customer.descriptive_name,
                campaign.name,
                metrics.cost_micros,
                metrics.impressions,
                metrics.clicks,
                metrics.ctr,
                metrics.average_cpc,
                metrics.average_cpm,
                metrics.conversions,
                metrics.cost_per_conversion
            FROM campaign
            WHERE segments.date BETWEEN '{$since}' AND '{$until}'
        ";

        return $this->request($query, 'detail');
    }

    public function getInsightsByAgeGender(?string $since = null, ?string $until = null)
    {
        $since = $since ?: date('Y-m-d', strtotime('-5 days'));
        $until = $until ?: date('Y-m-d');

        $queryAge = "
            SELECT
                segments.date,
                customer.descriptive_name,
                campaign.name,
                ad_group_criterion.age_range.type,
                metrics.cost_micros,
                metrics.impressions,
                metrics.clicks,
                metrics.ctr,
                metrics.average_cpc,
                metrics.average_cpm,
                metrics.conversions,
                metrics.cost_per_conversion
            FROM age_range_view
            WHERE segments.date BETWEEN '{$since}' AND '{$until}'
        ";

        $queryGender = "
            SELECT
                segments.date,
                customer.descriptive_name,
                campaign.name,
                ad_group_criterion.gender.type,
                metrics.cost_micros,
                metrics.impressions,
                metrics.clicks,
                metrics.ctr,
                metrics.average_cpc,
                metrics.average_cpm,
                metrics.conversions,
                metrics.cost_per_conversion
            FROM gender_view
            WHERE segments.date BETWEEN '{$since}' AND '{$until}'
        ";

        $resAge    = $this->executeQuery($queryAge);
        $resGender = $this->executeQuery($queryGender);

        if (!$resAge['status']) {
            return [
                'status'  => false,
                'type'    => 'detail_age_gender',
                'error'   => $resAge['error'] ?? null,
                'message' => $resAge['message'] ?? 'Error consultando edad'
            ];
        }

        $rowsAge    = $this->transformDataAgeGender($resAge['data'], 'age');
        $rowsGender = $resGender['status'] ? $this->transformDataAgeGender($resGender['data'], 'gender') : [];

        return [
            'status' => true,
            'type'   => 'detail_age_gender',
            'rows'   => array_merge($rowsAge, $rowsGender)
        ];
    }

    public function getInsightsByPlatform(?string $since = null, ?string $until = null)
    {
        $since = $since ?: date('Y-m-d', strtotime('-5 days'));
        $until = $until ?: date('Y-m-d');

        $query = "
            SELECT
                segments.date,
                segments.ad_network_type,
                customer.descriptive_name,
                campaign.name,
                metrics.cost_micros,
                metrics.impressions,
                metrics.clicks,
                metrics.conversions
            FROM campaign
            WHERE segments.date BETWEEN '{$since}' AND '{$until}'
        ";

        return $this->request($query, 'detail_platform');
    }

    private function request($query, $type = 'detail')
    {
        $response = $this->executeQuery($query);

        if (!$response['status']) {
            return [
                'status'  => false,
                'type'    => $type,
                'error'   => $response['error'] ?? null,
                'message' => $response['message'] ?? 'Error en la petición a Google Ads'
            ];
        }

        if (empty($response['data'])) {
            return [
                'status'  => false,
                'type'    => $type,
                'message' => 'Google Ads no devolvió datos'
            ];
        }

        $rows = ($type === 'detail_platform')
            ? $this->transformDataPlatform($response['data'])
            : $this->transformData($response['data']);

        return [
            'status' => true,
            'type'   => $type,
            'rows'   => $rows
        ];
    }

    private function executeQuery($query, bool $retryOnAuthError = true)
    {
        try {
            // Si no hay access_token cargado, intentamos generarlo con el refresh_token
            if (empty($this->accessToken)) {
                $refresh = $this->refreshAccessToken();
                if (!$refresh['status']) {
                    return $refresh;
                }
            }

            $url = "https://googleads.googleapis.com/{$this->version}/customers/{$this->customerId}/googleAds:searchStream";

            $headers = [
                'Content-Type'    => 'application/json',
                'Authorization'   => 'Bearer ' . $this->accessToken,
                'developer-token' => $this->developerToken,
            ];

            if (!empty($this->loginCustomerId)) {
                $headers['login-customer-id'] = $this->loginCustomerId;
            }

            $cleanQuery = trim(preg_replace('/\s+/', ' ', $query));
            $payload    = json_encode(['query' => $cleanQuery], JSON_UNESCAPED_UNICODE);
            $client     = \Config\Services::curlrequest();

            $response = $client->setBody($payload)->request('POST', $url, [
                'headers'     => $headers,
                'http_errors' => false
            ]);

            // Si Google responde 401 (token expirado), renovamos y reintentamos 1 vez
            if ($response->getStatusCode() === 401 && $retryOnAuthError) {
                $refresh = $this->refreshAccessToken();
                if ($refresh['status']) {
                    return $this->executeQuery($query, false);
                }
                return $refresh;
            }

            $rawBody = $response->getBody();
            $body    = json_decode($rawBody, true);
            $results = [];

            if (is_array($body)) {
                if (isset($body['error'])) {
                    $errorMsg = $body['error']['message'] ?? 'Bad Request';
                    $details  = isset($body['error']['details']) ? ' | ' . json_encode($body['error']['details']) : '';
                    return [
                        'status'  => false,
                        'message' => $errorMsg . $details,
                        'error'   => $body['error']
                    ];
                }

                foreach ($body as $batch) {
                    if (isset($batch['error'])) {
                        $errorMsg = $batch['error']['message'] ?? 'Error en lote';
                        $details  = isset($batch['error']['details']) ? ' | ' . json_encode($batch['error']['details']) : '';
                        return [
                            'status'  => false,
                            'message' => $errorMsg . $details,
                            'error'   => $batch['error']
                        ];
                    }
                    if (isset($batch['results']) && is_array($batch['results'])) {
                        $results = array_merge($results, $batch['results']);
                    }
                }
            } elseif ($response->getStatusCode() >= 400) {
                return [
                    'status'  => false,
                    'message' => 'HTTP ' . $response->getStatusCode() . ': ' . strip_tags($rawBody)
                ];
            }

            return [
                'status' => true,
                'data'   => $results
            ];
        } catch (\Exception $e) {
            return [
                'status'  => false,
                'message' => $e->getMessage()
            ];
        }
    }

    private function transformData($rows)
    {
        $result = [];

        foreach ($rows as $row) {
            $metrics  = $row['metrics'] ?? [];
            $campaign = $row['campaign'] ?? [];
            $customer = $row['customer'] ?? [];
            $segments = $row['segments'] ?? [];

            $result[] = [
                'fecha'                           => $segments['date'] ?? null,
                'account_name'                    => $customer['descriptiveName'] ?? '',
                'campaign_name'                   => $campaign['name'] ?? 'Todos',
                'spend'                           => $this->microsToCurrency($metrics['costMicros'] ?? 0),
                'reach'                           => 0,
                'impressions'                     => (int)($metrics['impressions'] ?? 0),
                'frequency'                       => 0.0,
                'ctr'                             => round(((float)($metrics['ctr'] ?? 0)) * 100, 4),
                'cpc'                             => $this->microsToCurrency($metrics['averageCpc'] ?? 0),
                'cpp'                             => 0.0,
                'cpm'                             => $this->microsToCurrency($metrics['averageCpm'] ?? 0),
                'clics_enlace'                    => (int)($metrics['clicks'] ?? 0),
                'conversacion_mensajes_iniciados' => (float)($metrics['conversions'] ?? 0),
                'costo_conversacion'              => $this->microsToCurrency($metrics['costPerConversion'] ?? 0)
            ];
        }

        return $result;
    }

    private function transformDataAgeGender($rows, $dimension = 'age')
    {
        $result = [];

        foreach ($rows as $row) {
            $metrics   = $row['metrics'] ?? [];
            $campaign  = $row['campaign'] ?? [];
            $customer  = $row['customer'] ?? [];
            $segments  = $row['segments'] ?? [];
            $criterion = $row['adGroupCriterion'] ?? [];

            $edad = ($dimension === 'age')
                ? $this->mapAge($criterion['ageRange']['type'] ?? 'UNDETERMINED')
                : 'Todos';

            $sexo = ($dimension === 'gender')
                ? $this->mapGender($criterion['gender']['type'] ?? 'UNDETERMINED')
                : 'Todos';

            $result[] = [
                'fecha'                           => $segments['date'] ?? null,
                'account_name'                    => $customer['descriptiveName'] ?? '',
                'campaign_name'                   => $campaign['name'] ?? 'Todos',
                'edad'                            => $edad,
                'sexo'                            => $sexo,
                'spend'                           => $this->microsToCurrency($metrics['costMicros'] ?? 0),
                'reach'                           => 0,
                'impressions'                     => (int)($metrics['impressions'] ?? 0),
                'frequency'                       => 0.0,
                'ctr'                             => round(((float)($metrics['ctr'] ?? 0)) * 100, 4),
                'cpc'                             => $this->microsToCurrency($metrics['averageCpc'] ?? 0),
                'cpp'                             => 0.0,
                'cpm'                             => $this->microsToCurrency($metrics['averageCpm'] ?? 0),
                'clics_enlace'                    => (int)($metrics['clicks'] ?? 0),
                'conversacion_mensajes_iniciados' => (float)($metrics['conversions'] ?? 0),
                'costo_conversacion'              => $this->microsToCurrency($metrics['costPerConversion'] ?? 0)
            ];
        }

        return $result;
    }

    private function transformDataPlatform($rows)
    {
        $grouped = [];

        foreach ($rows as $row) {
            $metrics  = $row['metrics'] ?? [];
            $customer = $row['customer'] ?? [];
            $campaign = $row['campaign'] ?? [];
            $segments = $row['segments'] ?? [];

            $fecha        = $segments['date'] ?? null;
            $accountName  = $customer['descriptiveName'] ?? '';
            $campaignName = $campaign['name'] ?? 'Todos';
            $plataforma   = $this->mapPlatform($segments['adNetworkType'] ?? 'UNKNOWN');
            $key          = $fecha . '|' . $accountName . '|' . $campaignName . '|' . $plataforma;

            if (!isset($grouped[$key])) {
                $grouped[$key] = [
                    'fecha'                           => $fecha,
                    'account_name'                    => $accountName,
                    'campaign_name'                   => $campaignName,
                    'plataforma'                      => $plataforma,
                    'spend'                           => 0.0,
                    'reach'                           => 0,
                    'impressions'                     => 0,
                    'clics_enlace'                    => 0,
                    'conversacion_mensajes_iniciados' => 0.0
                ];
            }

            $grouped[$key]['spend']                           += $this->microsToCurrency($metrics['costMicros'] ?? 0);
            $grouped[$key]['impressions']                     += (int)($metrics['impressions'] ?? 0);
            $grouped[$key]['clics_enlace']                    += (int)($metrics['clicks'] ?? 0);
            $grouped[$key]['conversacion_mensajes_iniciados'] += (float)($metrics['conversions'] ?? 0);
        }

        $result = [];

        foreach ($grouped as $g) {
            $leads = $g['conversacion_mensajes_iniciados'];

            $result[] = [
                'fecha'                           => $g['fecha'],
                'account_name'                    => $g['account_name'],
                'campaign_name'                   => $g['campaign_name'],
                'plataforma'                      => $g['plataforma'],
                'spend'                           => $g['spend'],
                'reach'                           => 0,
                'impressions'                     => $g['impressions'],
                'frequency'                       => 0.0,
                'ctr'                             => $g['impressions'] > 0 ? ($g['clics_enlace'] / $g['impressions']) * 100 : 0,
                'cpc'                             => $g['clics_enlace'] > 0 ? $g['spend'] / $g['clics_enlace'] : 0,
                'cpp'                             => 0.0,
                'cpm'                             => $g['impressions'] > 0 ? ($g['spend'] / $g['impressions']) * 1000 : 0,
                'clics_enlace'                    => $g['clics_enlace'],
                'conversacion_mensajes_iniciados' => $leads,
                'costo_conversacion'              => $leads > 0 ? $g['spend'] / $leads : 0
            ];
        }

        return $result;
    }

    private function microsToCurrency($micros)
    {
        return round(((float)$micros) / 1000000, 2);
    }

    private function mapPlatform($network)
    {
        $map = [
            'SEARCH'          => 'Google Search',
            'SEARCH_PARTNERS' => 'Search Partners',
            'CONTENT'         => 'Google Display',
            'YOUTUBE_SEARCH'  => 'YouTube Search',
            'YOUTUBE_WATCH'   => 'YouTube',
            'MIXED'           => 'Cross-Network (PMax)',
            'UNKNOWN'         => 'Desconocido',
            'UNSPECIFIED'     => 'Desconocido'
        ];

        return $map[$network] ?? ucfirst(strtolower(str_replace('_', ' ', $network)));
    }

    private function mapGender($gender)
    {
        $map = [
            'MALE'         => 'Hombre',
            'FEMALE'       => 'Mujer',
            'UNDETERMINED' => 'Desconocido',
            'UNKNOWN'      => 'Desconocido'
        ];

        return $map[$gender] ?? 'Desconocido';
    }

    private function mapAge($age)
    {
        $map = [
            'AGE_RANGE_18_24'        => '18-24',
            'AGE_RANGE_25_34'        => '25-34',
            'AGE_RANGE_35_44'        => '35-44',
            'AGE_RANGE_45_54'        => '45-54',
            'AGE_RANGE_55_64'        => '55-64',
            'AGE_RANGE_65_UP'        => '65+',
            'AGE_RANGE_UNDETERMINED' => 'Desconocido',
            'UNKNOWN'                => 'Desconocido'
        ];

        return $map[$age] ?? 'Desconocido';
    }
}