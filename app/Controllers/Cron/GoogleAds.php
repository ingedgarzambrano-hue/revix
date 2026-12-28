<?php

namespace App\Controllers\Cron;

use App\Controllers\BaseController;
use App\Models\GoogleAccountModel;
use App\Models\GoogleAdsInsightsDetailsModel;
use App\Models\GoogleAdsInsightsModel;
use App\Models\GoogleAdsInsightsNetworksModel;
use App\Services\GoogleAdsService;

class GoogleAds extends BaseController
{
    public function sync(bool $internalCall = false)
    {
        set_time_limit(300);

        // Permitir siempre si se ejecuta desde terminal (CLI / Crontab)
        if (!is_cli() && !$internalCall) {
            $expectedToken = env('CRON_SECRET_TOKEN');
            $providedToken = $this->request->getHeaderLine('X-Cron-Token')
                          ?: $this->request->getGet('token');

            if (empty($expectedToken) || !hash_equals($expectedToken, (string) $providedToken)) {
                return $this->response
                    ->setStatusCode(403)
                    ->setJSON([
                        'status'  => false,
                        'message' => 'Acceso denegado: token de cron inválido o ausente.'
                    ]);
            }
        }

        $desde = $this->request->getGet('desde') ?: null;
        $hasta = $this->request->getGet('hasta') ?: null;

        $accountModel  = new GoogleAccountModel();
        $model         = new GoogleAdsInsightsModel();
        $modelDetails  = new GoogleAdsInsightsDetailsModel();
        $modelNetworks = new GoogleAdsInsightsNetworksModel();

        $cuentas = $accountModel->where('activo', 1)->findAll();

        $totalRows = 0;
        $errores   = [];

        foreach ($cuentas as $cuenta) {

            $googleService = new GoogleAdsService($cuenta);

            $data          = $googleService->getInsights($desde, $hasta);
            $dataAgeGender = $googleService->getInsightsByAgeGender($desde, $hasta);
            $dataPlatform  = $googleService->getInsightsByPlatform($desde, $hasta);

            // Si el token se renovó durante la ejecución, lo guardamos en BD
            $latestToken = $googleService->getAccessToken();
            if (!empty($latestToken) && $latestToken !== ($cuenta['access_token'] ?? '')) {
                $accountModel->update($cuenta['id'], ['access_token' => $latestToken]);
            }

            if (!$data['status']) {
                $errores[] = $cuenta['account_name'] . ' (detail): ' . ($data['message'] ?? json_encode($data['error'] ?? []));
            }

            if (!$dataAgeGender['status']) {
                $errores[] = $cuenta['account_name'] . ' (age_gender): ' . ($dataAgeGender['message'] ?? json_encode($dataAgeGender['error'] ?? []));
            }

            if (!$dataPlatform['status']) {
                $errores[] = $cuenta['account_name'] . ' (platform): ' . ($dataPlatform['message'] ?? json_encode($dataPlatform['error'] ?? []));
            }

            if (!empty($data['rows'])) {
                foreach ($data['rows'] as &$row) {
                    $row['account_name'] = $cuenta['account_name'] ?: $row['account_name'];
                    $row['id_campana']   = $this->resolverIdCampana($cuenta, $row['campaign_name'] ?? '');
                }
                unset($row);

                $model->upsertBatch($data['rows']);
                $totalRows += count($data['rows']);
            }

            if (!empty($dataAgeGender['rows'])) {
                foreach ($dataAgeGender['rows'] as &$row) {
                    $row['account_name'] = $cuenta['account_name'] ?: $row['account_name'];
                    $row['id_campana']   = $this->resolverIdCampana($cuenta, $row['campaign_name'] ?? '');
                }
                unset($row);

                $modelDetails->upsertBatch($dataAgeGender['rows']);
                $totalRows += count($dataAgeGender['rows']);
            }

            if (!empty($dataPlatform['rows'])) {
                foreach ($dataPlatform['rows'] as &$row) {
                    $row['account_name']  = $cuenta['account_name'] ?: $row['account_name'];
                    $row['campaign_name'] = $row['campaign_name'] ?? 'Todos';
                    $row['id_campana']    = $this->resolverIdCampana($cuenta, $row['campaign_name']);
                }
                unset($row);

                $modelNetworks->upsertBatch($dataPlatform['rows']);
                $totalRows += count($dataPlatform['rows']);
            }
        }

        $result = [
            'status'  => empty($errores),
            'message' => empty($errores) ? 'Google Ads sincronizado correctamente' : 'Google Ads sincronizado con errores',
            'rows'    => $totalRows,
            'errores' => $errores
        ];

        return $this->response->setJSON($result);
    }

    private function resolverIdCampana(array $cuenta, string $campaignName): int
    {
        $idCuenta = (int)($cuenta['id_campana'] ?? 0);
        if ($idCuenta > 0) {
            return $idCuenta;
        }

        $nombre = mb_strtoupper($campaignName, 'UTF-8');
        if (str_contains($nombre, 'CLARO')) {
            return 3;
        }
        if (str_contains($nombre, 'WOM')) {
            return 1;
        }

        return 0;
    }
}