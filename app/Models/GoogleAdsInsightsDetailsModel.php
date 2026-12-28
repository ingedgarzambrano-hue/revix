<?php

namespace App\Models;

use CodeIgniter\Model;

class GoogleAdsInsightsDetailsModel extends Model
{
    protected $table            = 'google_ads_insights_details';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'fecha',
        'account_name',
        'id_campana',
        'campaign_name',
        'edad',
        'sexo',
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

    public function upsertBatch(array $rows): void
    {
        if (empty($rows)) {
            return;
        }

        $sql = "
            INSERT INTO {$this->table} (
                fecha, account_name, id_campana, campaign_name, edad, sexo, spend, reach,
                impressions, frequency, ctr, cpc, cpp, cpm, clics_enlace,
                conversacion_mensajes_iniciados, costo_conversacion
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ON DUPLICATE KEY UPDATE
                id_campana                      = VALUES(id_campana),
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
                costo_conversacion              = VALUES(costo_conversacion)
        ";

        foreach ($rows as $row) {
            $this->db->query($sql, [
                $row['fecha'] ?? null,
                $row['account_name'] ?? '',
                (int)($row['id_campana'] ?? 0),
                $row['campaign_name'] ?? 'Todos',
                $row['edad'] ?? 'Todos',
                $row['sexo'] ?? 'Todos',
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