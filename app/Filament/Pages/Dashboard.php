<?php

namespace App\Filament\Pages;

use App\Filament\Widgets\DashboardOverview;
use App\Filament\Widgets\RevenueChart;
use Filament\Pages\Dashboard as BaseDashboard;

class Dashboard extends BaseDashboard
{
    protected static ?string $navigationLabel = 'Tableau de bord';

    protected static ?string $title = 'Vue d’ensemble OrdiGame';

    /** @return array<class-string> */
    public function getWidgets(): array
    {
        return [DashboardOverview::class, RevenueChart::class];
    }
}
