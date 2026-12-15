<?php

namespace App\Filament\Widgets;

use App\Models\Catalog\Product;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;

class TopGames extends TableWidget
{
    protected static ?int $sort = 4;

    public static function canView(): bool
    {
        return auth('admin')->user()?->can('orders.view') ?? false;
    }

    public function table(Table $table): Table
    {
        return $table
            ->heading('Jeux les plus vendus')
            ->query(Product::query()
                ->withCount(['orderItems as sales_count' => fn (Builder $query) => $query->whereHas(
                    'order',
                    fn (Builder $orderQuery) => $orderQuery->where('status', 'paid'),
                )])
                ->withSum(['orderItems as revenue_amount' => fn (Builder $query) => $query->whereHas(
                    'order',
                    fn (Builder $orderQuery) => $orderQuery->where('status', 'paid'),
                )], 'total_amount')
                ->whereHas('orderItems.order', fn (Builder $query) => $query->where('status', 'paid'))
                ->orderByDesc('sales_count')
                ->limit(5))
            ->columns([
                TextColumn::make('title')->label('Jeu')->searchable(),
                TextColumn::make('sales_count')->label('Ventes')->numeric()->sortable(),
                TextColumn::make('revenue_amount')
                    ->label('Chiffre d’affaires')
                    ->formatStateUsing(fn (int $state): string => number_format($state, 0, ',', ' ').' XOF')
                    ->sortable(),
            ])
            ->paginated(false);
    }
}
