<?php

namespace App\Filament\Widgets;

use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\DB;
use Throwable;

class SystemHealth extends StatsOverviewWidget
{
    protected ?string $heading = 'État technique';

    protected static ?int $sort = 5;

    public static function canView(): bool
    {
        return auth('admin')->user()?->hasAnyPermission(['settings.manage', 'audit.view']) ?? false;
    }

    protected function getStats(): array
    {
        try {
            DB::select('SELECT 1');
            $database = 'Opérationnelle';
            $databaseColor = 'success';
        } catch (Throwable) {
            $database = 'Erreur';
            $databaseColor = 'danger';
        }

        $storagePath = storage_path('app');
        $storageReady = is_dir($storagePath) && is_writable($storagePath);
        $queueDriver = (string) config('queue.default');
        $mailDriver = (string) config('mail.default');

        return [
            Stat::make('Base de données', $database)
                ->icon(Heroicon::OutlinedCircleStack)
                ->color($databaseColor),
            Stat::make('Stockage local', $storageReady ? 'Accessible' : 'Indisponible')
                ->icon(Heroicon::OutlinedServerStack)
                ->color($storageReady ? 'success' : 'danger'),
            Stat::make('File d’attente', $queueDriver === 'sync' ? 'Synchrone' : "Pilote : {$queueDriver}")
                ->description($queueDriver === 'sync' ? 'Les tâches tournent dans la requête web.' : 'État du worker non mesuré.')
                ->icon(Heroicon::OutlinedQueueList)
                ->color($queueDriver === 'sync' ? 'warning' : 'info'),
            Stat::make('Envoi des emails', $mailDriver === 'log' ? 'Journal local' : "Pilote : {$mailDriver}")
                ->description($mailDriver === 'log' ? 'Les emails ne sont pas envoyés à leurs destinataires.' : 'État du fournisseur à vérifier.')
                ->icon(Heroicon::OutlinedEnvelope)
                ->color($mailDriver === 'log' ? 'warning' : 'info'),
            Stat::make('Planification et sauvegardes', 'État non mesuré')
                ->description('Aucun contrôle de heartbeat ou de sauvegarde n’est configuré.')
                ->icon(Heroicon::OutlinedClock)
                ->color('gray'),
        ];
    }
}
