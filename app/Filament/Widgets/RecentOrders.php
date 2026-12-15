<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Commerce\Orders\OrderResource;
use App\Models\Commerce\Order;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class RecentOrders extends TableWidget
{
    protected static ?int $sort = 4;

    protected int|string|array $columnSpan = 'full';

    public static function canView(): bool
    {
        return auth('admin')->user()?->can('orders.view') ?? false;
    }

    public function table(Table $table): Table
    {
        return $table
            ->heading('Dernières commandes')
            ->query(Order::query()->with(['user', 'payments'])->latest())
            ->columns([
                TextColumn::make('reference')->label('Commande')->searchable(),
                TextColumn::make('user.name')->label('Client')->searchable(),
                TextColumn::make('total_amount')
                    ->label('Montant')
                    ->formatStateUsing(fn (int $state): string => number_format($state, 0, ',', ' ').' XOF'),
                TextColumn::make('created_at')->label('Date')->dateTime('d/m/Y H:i')->sortable(),
                TextColumn::make('status')
                    ->label('Commande')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'paid' => 'Payée',
                        'pending' => 'En attente',
                        'cancelled' => 'Annulée',
                        'expired' => 'Expirée',
                        'refunded' => 'Remboursée',
                        default => $state,
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'paid' => 'success',
                        'pending' => 'warning',
                        'refunded', 'cancelled', 'expired' => 'gray',
                        default => 'info',
                    }),
                TextColumn::make('payment_status')
                    ->label('Paiement')
                    ->state(fn (Order $record): string => $record->payments->sortByDesc('created_at')->first()?->status ?? 'none')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'succeeded' => 'Réussi',
                        'pending', 'initiated' => 'En attente',
                        'failed' => 'Échoué',
                        'expired' => 'Expiré',
                        'flagged' => 'À vérifier',
                        default => 'Aucun paiement',
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'succeeded' => 'success',
                        'pending', 'initiated', 'flagged' => 'warning',
                        'failed', 'expired' => 'danger',
                        default => 'gray',
                    }),
            ])
            ->defaultSort('created_at', 'desc')
            ->paginated([5, 10])
            ->defaultPaginationPageOption(5)
            ->recordUrl(fn (Order $record): string => OrderResource::getUrl('view', ['record' => $record]));
    }
}
