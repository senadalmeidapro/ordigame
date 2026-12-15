<?php

namespace App\Filament\Pages;

use App\Filament\Widgets\DashboardOverview;
use App\Filament\Widgets\OperationalAlerts;
use App\Filament\Widgets\RecentAdminActivity;
use App\Filament\Widgets\RecentOrders;
use App\Filament\Widgets\RevenueChart;
use App\Filament\Widgets\SystemHealth;
use App\Filament\Widgets\TopGames;
use Filament\Pages\Dashboard as BaseDashboard;

class Dashboard extends BaseDashboard
{
    protected static ?string $navigationLabel = 'Tableau de bord';

    protected static ?string $title = 'Tableau de bord';

    /** @return array<class-string> */
    public function getWidgets(): array
    {
        return [
            DashboardOverview::class,
            OperationalAlerts::class,
            TopGames::class,
            RevenueChart::class,
            RecentOrders::class,
            SystemHealth::class,
            RecentAdminActivity::class,
        ];
    }
}
