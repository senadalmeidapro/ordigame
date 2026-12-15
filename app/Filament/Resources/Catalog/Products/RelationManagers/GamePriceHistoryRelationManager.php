<?php

namespace App\Filament\Resources\Catalog\Products\RelationManagers;

use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class GamePriceHistoryRelationManager extends RelationManager
{
    protected static string $relationship = 'priceHistories';

    protected static ?string $title = 'Historique des prix du jeu';

    protected static ?string $label = 'changement de prix';

    protected static ?string $pluralLabel = 'historique des prix';

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('old_price_amount')->label('Ancien prix')->formatStateUsing(fn (int $state): string => number_format($state, 0, ',', ' ').' XOF'),
                TextColumn::make('new_price_amount')->label('Nouveau prix')->formatStateUsing(fn (int $state): string => number_format($state, 0, ',', ' ').' XOF'),
                TextColumn::make('changedBy.display_name')->label('Modifié par')->placeholder('Système'),
                TextColumn::make('changed_at')->label('Date')->dateTime('d/m/Y H:i')->sortable(),
            ])
            ->defaultSort('changed_at', 'desc');
    }

    public function isReadOnly(): bool
    {
        return true;
    }
}
