<?php

namespace App\Controllers\Cron;

use App\Controllers\BaseController;
use App\Models\FbAdsInsightsDetailsModel;
use App\Models\FbAdsInsightsModel;
use App\Models\FbAdsInsightsSocialNetworksModel;
use App\Models\MetaAccountModel;
use App\Services\MetaAdsService;

class MetaAds extends BaseController
{
    public function sync(bool $internalCall = false)
    {
        set_time_limit(300);

        // Permitir siempre si se ejecuta desde terminal (CLI / Crontab) o llamada interna autenticada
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

        $accountModel        = new MetaAccountModel();
        $model               = new FbAdsInsightsModel();
        $modelDetails        = new FbAdsInsightsDetailsModel();
        $modelSocialNetworks = new FbAdsInsightsSocialNetworksModel();

        $cuentas = $accountModel->where('activo', 1)->findAll();

        $totalRows = 0;
        $errores   = [];

        foreach ($cuentas as $cuenta) {
            $metaService = new MetaAdsService($cuenta['ad_account_id'], $cuenta['access_token']);

            $data          = $metaService->getInsights();
            $dataCamp      = $metaService->getCampaignSummary();
            $dataAgeGender = $metaService->getInsightsByAgeGender();
            $dataPlatform  = $metaService->getInsightsByPlatform();

            if (!$data['status']) {
                $errores[] = $cuenta['account_name'] . ' (detail): ' . ($data['message'] ?? json_encode($data['error'] ?? []));
            }

            if (!$dataCamp['status']) {
                $errores[] = $cuenta['account_name'] . ' (campaign): ' . ($dataCamp['message'] ?? json_encode($dataCamp['error'] ?? []));
            }

            if (!$dataAgeGender['status']) {
                $errores[] = $cuenta['account_name'] . ' (age_gender): ' . ($dataAgeGender['message'] ?? json_encode($dataAgeGender['error'] ?? []));
            }

            if (!$dataPlatform['status']) {
                $errores[] = $cuenta['account_name'] . ' (platform): ' . ($dataPlatform['message'] ?? json_encode($dataPlatform['error'] ?? []));
            }

            // 1. Combinar y deduplicar insights + campaign summary antes de upsertBatch
            $insightsUnicos = [];
            foreach (array_merge($data['rows'] ?? [], $dataCamp['rows'] ?? []) as $row) {
                $row['account_name'] = $cuenta['account_name'] ?: $row['account_name'];
                $key = $row['fecha'] . '|' . $row['account_name'] . '|' . $row['campaign_name'];
                $insightsUnicos[$key] = $row;
            }

            if (!empty($insightsUnicos)) {
                $loteInsights = array_values($insightsUnicos);
                $model->upsertBatch($loteInsights);
                $totalRows += count($loteInsights);
            }

            // 2. Edad y género en lote
            if (!empty($dataAgeGender['rows'])) {
                $detallesUnicos = [];
                foreach ($dataAgeGender['rows'] as $row) {
                    $row['account_name'] = $cuenta['account_name'] ?: $row['account_name'];
                    $key = $row['fecha'] . '|' . $row['account_name'] . '|' . $row['campaign_name'] . '|' . $row['edad'] . '|' . $row['sexo'];
                    $detallesUnicos[$key] = $row;
                }

                $loteDetalles = array_values($detallesUnicos);
                $modelDetails->upsertBatch($loteDetalles);
                $totalRows += count($loteDetalles);
            }

            // 3. Plataformas en lote
            if (!empty($dataPlatform['rows'])) {
                $redesUnicas = [];
                foreach ($dataPlatform['rows'] as $row) {
                    $row['account_name'] = $cuenta['account_name'] ?: $row['account_name'];
                    $key = $row['fecha'] . '|' . $row['account_name'] . '|' . $row['plataforma'];
                    $redesUnicas[$key] = $row;
                }

                $loteRedes = array_values($redesUnicas);
                $modelSocialNetworks->upsertBatch($loteRedes);
                $totalRows += count($loteRedes);
            }
        }

        $result = [
            'status'  => empty($errores),
            'message' => empty($errores) ? 'Meta Ads sincronizado correctamente' : 'Meta Ads sincronizado con errores',
            'rows'    => $totalRows,
            'errores' => $errores
        ];

        return $this->response->setJSON($result);
    }
}