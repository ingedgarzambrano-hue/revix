<?php

namespace App\Models;

use CodeIgniter\Model;

class FbAdsInsightsSocialNetworksModel extends Model
{
    protected $table = 'fb_ads_insights_social_networks';

    protected $primaryKey = 'id';

    protected $allowedFields = [
        'fecha',
        'account_name',
        'plataforma',
        'spend',
        'reach',
        'impressions',
        'frequency',
        'ctr',
        'cpc',
        'cpp',
        'cpm',
        'clics_enlace',
        'conversacion_mensajes_iniciados',
        'costo_conversacion'
    ];

    protected $useTimestamps = true;

    public function upsertBatch(array $rows): void
    {
        if (empty($rows)) {
            return;
        }

        $sql = "
            INSERT INTO {$this->table} (
                fecha, account_name, plataforma, spend, reach,
                impressions, frequency, ctr, cpc, cpp, cpm, clics_enlace,
                conversacion_mensajes_iniciados, costo_conversacion, created_at, updated_at
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())
            ON DUPLICATE KEY UPDATE
                spend                           = VALUES(spend),
                reach                           = VALUES(reach),
                impressions                     = VALUES(impressions),
                frequency                       = VALUES(frequency),
                ctr                             = VALUES(ctr),
                cpc                             = VALUES(cpc),
                cpp                             = VALUES(cpp),
                cpm                             = VALUES(cpm),
                clics_enlace                    = VALUES(clics_enlace),
                conversacion_mensajes_iniciados = VALUES(conversacion_mensajes_iniciados),
                costo_conversacion              = VALUES(costo_conversacion),
                updated_at                      = NOW()
        ";

        foreach ($rows as $row) {
            $this->db->query($sql, [
                $row['fecha'] ?? null,
                $row['account_name'] ?? '',
                $row['plataforma'] ?? 'Desconocido',
                (float)($row['spend'] ?? 0),
                (int)($row['reach'] ?? 0),
                (int)($row['impressions'] ?? 0),
                (float)($row['frequency'] ?? 0),
                (float)($row['ctr'] ?? 0),
                (float)($row['cpc'] ?? 0),
                (float)($row['cpp'] ?? 0),
                (float)($row['cpm'] ?? 0),
                (int)($row['clics_enlace'] ?? 0),
                (float)($row['conversacion_mensajes_iniciados'] ?? 0),
                (float)($row['costo_conversacion'] ?? 0),
            ]);
        }
    }
}