<?php

namespace App\Console\Commands;

use App\Services\DispatchService;
use Illuminate\Console\Command;

class RedispatchAlertes extends Command
{
    protected $signature =
        'alertes:redispatch';

    protected $description =
        'Réessaie automatiquement les alertes en attente de ressource';

    public function handle(
        DispatchService $dispatchService
    ): int {
        $nombre =
            $dispatchService
                ->redispatcherEnAttente();

        $this->info(
            "{$nombre} alerte(s) ont été affectée(s)."
        );

        return self::SUCCESS;
    }
}