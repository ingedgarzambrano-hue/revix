<?php

namespace App\Services;

class MetaAdsService
{
    private $accessToken;
    private $adAccountId;
    private $version;

    public function __construct($adAccountId = null, $accessToken = null)
    {
        $this->adAccountId = $adAccountId ?: env('META_AD_ACCOUNT_ID');
        $this->accessToken = $accessToken ?: env('META_ACCESS_TOKEN');
        $this->version = 'v25.0';
    }

    public function getInsights()
    {
        $fields = [
            'account_name',
            'campaign_name',
            'spend',
            'reach',
            'impressions',
            'frequency',
            'ctr',
            'cpc',
            'cpp',
            'cpm',
            'actions',
            'cost_per_action_type'
        ];

        $params = [
            'fields' => implode(',', $fields),
            'level' => 'campaign',
            'time_increment' => 1,
            'time_range' => json_encode([
                'since' => date('Y-m-d', strtotime('-5 days')),
                'until' => date('Y-m-d')
            ]),
            'limit' => 500,
            'access_token' => $this->accessToken
        ];

        return $this->request($params, 'detail');
    }

    public function getCampaignSummary()
    {
        $fields = [
            'account_name',
            'campaign_name',
            'spend',
            'reach',
            'impressions',
            'frequency',
            'ctr',
            'cpc',
            'cpp',
            'cpm',
            'actions',
            'cost_per_action_type'
        ];

        $params = [
            'fields' => implode(',', $fields),
            'time_increment' => 1,
            'time_range' => json_encode([
                'since' => date('Y-m-d', strtotime('-5 days')),
                'until' => date('Y-m-d')
            ]),
            'limit' => 500,
            'access_token' => $this->accessToken
        ];

        return $this->request($params, 'campaign');
    }

    public function getInsightsByAgeGender()
    {
        $fields = [
            'account_name',
            'campaign_name',
            'spend',
            'reach',
            'impressions',
            'frequency',
            'ctr',
            'cpc',
            'cpp',
            'cpm',
            'actions',
            'cost_per_action_type'
        ];

        $params = [
            'fields' => implode(',', $fields),
            'level' => 'campaign',
            'breakdowns' => 'age,gender',
            'time_increment' => 1,
            'time_range' => json_encode([
                'since' => date('Y-m-d', strtotime('-5 days')),
                'until' => date('Y-m-d')
            ]),
            'limit' => 500,
            'access_token' => $this->accessToken
        ];

        return $this->request($params, 'detail_age_gender');
    }

    public function getInsightsByPlatform()
    {
        $fields = [
            'account_name',
            'campaign_name',
            'spend',
            'reach',
            'impressions',
            'frequency',
            'ctr',
            'cpc',
            'cpp',
            'cpm',
            'actions',
            'cost_per_action_type'
        ];

        $params = [
            'fields' => implode(',', $fields),
            'level' => 'campaign',
            'breakdowns' => 'publisher_platform',
            'time_increment' => 1,
            'time_range' => json_encode([
                'since' => date('Y-m-d', strtotime('-5 days')),
                'until' => date('Y-m-d')
            ]),
            'limit' => 500,
            'access_token' => $this->accessToken
        ];

        return $this->request($params, 'detail_platform');
    }

    private function request($params, $type = 'detail')
    {
        try {

            $url = 'https://graph.facebook.com/' .
                $this->version . '/' .
                $this->adAccountId .
                '/insights?' .
                http_build_query($params);

            $client = \Config\Services::curlrequest();

            $response = $client->request('GET', $url, [

                'http_errors' => false
            ]);

            $body = json_decode($response->getBody(), true);

            //print_r($body);
            //die();

            /*
            |--------------------------------------------------------------------------
            | ERROR META
            |--------------------------------------------------------------------------
            */
            if (isset($body['error'])) {
                return [
                    'status' => false,
                    'type' => $type,
                    'error' => $body['error']
                ];
            }

            /*
            |--------------------------------------------------------------------------
            | SIN DATA
            |--------------------------------------------------------------------------
            */
            if (!isset($body['data'])) {
                return [
                    'status' => false,
                    'type' => $type,
                    'message' => 'Meta no devolvió datos'
                ];
            }

            /*
            |--------------------------------------------------------------------------
            | TRANSFORMAR
            |--------------------------------------------------------------------------
            */
            if ($type == 'detail_age_gender') {
                $rows = $this->transformDataAgeGender($body['data']);
            } elseif ($type == 'detail_platform') {
                $rows = $this->transformDataPlatform($body['data']);
            } else {
                $rows = $this->transformData($body['data']);
            }

            return [
                'status' => true,
                'type' => $type,
                'rows' => $rows
            ];
        } catch (\Exception $e) {
            return [
                'status' => false,
                'type' => $type,
                'message' => $e->getMessage()
            ];
        }
    }

    private function transformData($rows)
    {
        $result = [];

        foreach ($rows as $row) {

            $result[] = [

                'fecha' => $row['date_start'] ?? null,
                'account_name' => $row['account_name'] ?? '',
                // 'adset_name' => $row['adset_name'] ?? '',
                'campaign_name' => $row['campaign_name'] ?? 'Todos',
                'spend' => (float)($row['spend'] ?? 0),
                'reach' => (int)($row['reach'] ?? 0),
                'impressions' => (int)($row['impressions'] ?? 0),
                'frequency' => (float)($row['frequency'] ?? 0),
                'ctr' => (float)($row['ctr'] ?? 0),
                'cpc' => (float)($row['cpc'] ?? 0),
                'cpp' => (float)($row['cpp'] ?? 0),
                'cpm' => (float)($row['cpm'] ?? 0),
                'clics_enlace' => $this->getActionValue(
                    $row['actions'] ?? [],
                    'link_click'
                ),
                'conversacion_mensajes_iniciados' => $this->getActionValue(
                    $row['actions'] ?? [],
                    'onsite_conversion.messaging_conversation_started_7d'
                ),
                'costo_conversacion' => $this->getActionValue(
                    $row['cost_per_action_type'] ?? [],
                    'onsite_conversion.messaging_conversation_started_7d'
                )
            ];
        }

        return $result;
    }

    private function transformDataAgeGender($rows)
    {
        $result = [];

        foreach ($rows as $row) {

            $result[] = [

                'fecha' => $row['date_start'] ?? null,
                'account_name' => $row['account_name'] ?? '',
                'campaign_name' => $row['campaign_name'] ?? 'Todos',
                'edad' => $row['age'] ?? 'unknown',
                'sexo' => $this->mapGender($row['gender'] ?? 'unknown'),
                'spend' => (float)($row['spend'] ?? 0),
                'reach' => (int)($row['reach'] ?? 0),
                'impressions' => (int)($row['impressions'] ?? 0),
                'frequency' => (float)($row['frequency'] ?? 0),
                'ctr' => (float)($row['ctr'] ?? 0),
                'cpc' => (float)($row['cpc'] ?? 0),
                'cpp' => (float)($row['cpp'] ?? 0),
                'cpm' => (float)($row['cpm'] ?? 0),
                'clics_enlace' => $this->getActionValue(
                    $row['actions'] ?? [],
                    'link_click'
                ),
                'conversacion_mensajes_iniciados' => $this->getActionValue(
                    $row['actions'] ?? [],
                    'onsite_conversion.messaging_conversation_started_7d'
                ),
                'costo_conversacion' => $this->getActionValue(
                    $row['cost_per_action_type'] ?? [],
                    'onsite_conversion.messaging_conversation_started_7d'
                )
            ];
        }

        return $result;
    }

    private function transformDataPlatform($rows)
    {
        // La tabla destino solo distingue por fecha + account_name + plataforma
        // (sin campaign_name), así que se agregan aquí los totales de todas
        // las campañas de una misma cuenta/plataforma/día antes de guardarlos.
        $grouped = [];

        foreach ($rows as $row) {

            $fecha = $row['date_start'] ?? null;
            $accountName = $row['account_name'] ?? '';
            $plataforma = $this->mapPlatform($row['publisher_platform'] ?? 'unknown');
            $key = $fecha . '|' . $accountName . '|' . $plataforma;

            if (!isset($grouped[$key])) {
                $grouped[$key] = [
                    'fecha' => $fecha,
                    'account_name' => $accountName,
                    'plataforma' => $plataforma,
                    'spend' => 0.0,
                    'reach' => 0,
                    'impressions' => 0,
                    'clics_enlace' => 0,
                    'conversacion_mensajes_iniciados' => 0
                ];
            }

            $grouped[$key]['spend'] += (float)($row['spend'] ?? 0);
            $grouped[$key]['reach'] += (int)($row['reach'] ?? 0);
            $grouped[$key]['impressions'] += (int)($row['impressions'] ?? 0);
            $grouped[$key]['clics_enlace'] += $this->getActionValue(
                $row['actions'] ?? [],
                'link_click'
            );
            $grouped[$key]['conversacion_mensajes_iniciados'] += $this->getActionValue(
                $row['actions'] ?? [],
                'onsite_conversion.messaging_conversation_started_7d'
            );
        }

        $result = [];

        foreach ($grouped as $g) {

            $leads = $g['conversacion_mensajes_iniciados'];

            $result[] = [
                'fecha' => $g['fecha'],
                'account_name' => $g['account_name'],
                'plataforma' => $g['plataforma'],
                'spend' => $g['spend'],
                'reach' => $g['reach'],
                'impressions' => $g['impressions'],
                'frequency' => $g['reach'] > 0 ? $g['impressions'] / $g['reach'] : 0,
                'ctr' => $g['impressions'] > 0 ? ($g['clics_enlace'] / $g['impressions']) * 100 : 0,
                'cpc' => $g['clics_enlace'] > 0 ? $g['spend'] / $g['clics_enlace'] : 0,
                'cpp' => $g['reach'] > 0 ? ($g['spend'] / $g['reach']) * 1000 : 0,
                'cpm' => $g['impressions'] > 0 ? ($g['spend'] / $g['impressions']) * 1000 : 0,
                'clics_enlace' => $g['clics_enlace'],
                'conversacion_mensajes_iniciados' => $leads,
                'costo_conversacion' => $leads > 0 ? $g['spend'] / $leads : 0
            ];
        }

        return $result;
    }

    private function mapPlatform($platform)
    {
        $map = [
            'facebook' => 'Facebook',
            'instagram' => 'Instagram',
            'audience_network' => 'Audience Network',
            'messenger' => 'Messenger',
            'unknown' => 'Desconocido'
        ];

        return $map[$platform] ?? ucfirst(str_replace('_', ' ', $platform));
    }

    private function mapGender($gender)
    {
        $map = [
            'male' => 'Hombre',
            'female' => 'Mujer',
            'unknown' => 'Desconocido'
        ];

        return $map[$gender] ?? 'Desconocido';
    }

    private function getActionValue($actions, $type)
    {
        if (!$actions || !is_array($actions)) {
            return 0;
        }

        foreach ($actions as $action) {

            if (($action['action_type'] ?? '') == $type) {
                return $action['value'];
            }
        }

        return 0;
    }
}
