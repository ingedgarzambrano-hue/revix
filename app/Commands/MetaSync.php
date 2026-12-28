<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;
use App\Controllers\Cron\MetaAds;

class MetaSync extends BaseCommand
{
    protected $group = 'Meta';

    protected $name = 'meta:sync';

    protected $description = 'Sincroniza campañas y anuncios de Meta Ads';

    public function run(array $params)
    {
        try {

            CLI::write('================================', 'yellow');
            CLI::write(' INICIANDO SINCRONIZACION META ', 'green');
            CLI::write('================================', 'yellow');

            $controller = new MetaAds();

            $response = $controller->sync();

            CLI::write('Sincronización completada.', 'green');

            CLI::write(
                date('Y-m-d H:i:s'),
                'yellow'
            );

        } catch (\Throwable $e) {

            CLI::error(
                'Error: ' . $e->getMessage()
            );

            log_message(
                'error',
                'Meta Sync Error: ' . $e->getMessage()
            );
        }
    }
}