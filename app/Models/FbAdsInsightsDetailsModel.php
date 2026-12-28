<?php

namespace App\Models;

use CodeIgniter\Model;

class FbAdsInsightsDetailsModel extends Model
{
    protected $table = 'fb_ads_insights_details';

    protected $primaryKey = 'id';

    protected $allowedFields = [
        'fecha',
        'account_name',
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

    protected $useTimestamps = true;

    public function getLeadsDetails($id_proyecto, $fechaIni, $fechaFin)
    {
        $builder = $this->db->table('fb_ads_insights_details fai')
            ->select('fai.*')
            ->where('fai.fecha >=', $fechaIni)
            ->where('fai.fecha <=', $fechaFin);

        if (!empty($id_proyecto)) {
            $builder->join('meta_accounts ma', 'ma.account_name = fai.account_name', 'inner')
                ->where('ma.id_campana', $id_proyecto);
        }

        return $builder
            ->orderBy('fai.fecha', 'DESC')
            ->get()
            ->getResultArray();
    }

    public function upsertBatch(array $rows): void
    {
        if (empty($rows)) {
            return;
        }

        $sql = "
            INSERT INTO {$this->table} (
                fecha, account_name, campaign_name, edad, sexo, spend, reach,
                impressions, frequency, ctr, cpc, cpp, cpm, clics_enlace,
                conversacion_mensajes_iniciados, costo_conversacion, created_at, updated_at
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())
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