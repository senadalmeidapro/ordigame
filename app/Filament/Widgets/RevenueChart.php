<?php

namespace App\Filament\Widgets;

use App\Models\Commerce\Order;
use Filament\Widgets\ChartWidget;

class RevenueChart extends ChartWidget
{
    protected static ?int $sort = 3;

    protected ?string $heading = 'Ventes et chiffre d’affaires';

    public ?string $filter = '30d';

    public static function canView(): bool
    {
        return auth('admin')->user()?->can('finance.view') ?? false;
    }

    protected function getFilters(): ?array
    {
        return ['7d' => '7 derniers jours', '30d' => '30 derniers jours', '90d' => '90 derniers jours'];
    }

    protected function getType(): string
    {
        return 'line';
    }

    protected function getData(): array
    {
        $days = match ($this->filter) {
            '7d' => 7,
            '90d' => 90,
            default => 30,
        };
        $start = now()->subDays($days - 1)->startOfDay();
        $rows = Order::query()
            ->where('status', 'paid')
            ->where('paid_at', '>=', $start)
            ->selectRaw('DATE(paid_at) as day, SUM(total_amount) as amount, COUNT(*) as orders_count')
            ->groupByRaw('DATE(paid_at)')
            ->orderBy('day')
            ->get()
            ->keyBy('day');

        $labels = [];
        $revenues = [];
        $orders = [];
        for ($offset = $days - 1; $offset >= 0; $offset--) {
            $date = now()->subDays($offset);
            $day = $date->toDateString();
            $labels[] = $date->format('d/m');
            $revenues[] = (int) ($rows[$day]->amount ?? 0);
            $orders[] = (int) ($rows[$day]->orders_count ?? 0);
        }

        return [
            'datasets' => [
                ['label' => 'Chiffre d’affaires (XOF)', 'data' => $revenues, 'fill' => 'start'],
                ['label' => 'Commandes payées', 'data' => $orders],
            ],
            'labels' => $labels,
        ];
    }
}
