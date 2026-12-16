<?php

namespace App\Filament\Resources\Catalog\ProductPriceHistories\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ProductPriceHistoryInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Évolution du prix')
                    ->description('Comparaison entre l’ancien prix et le nouveau prix du jeu.')
                    ->schema([
                        TextEntry::make('product.title')->label('Jeu'),
                        TextEntry::make('changed_by')->label('Modifié par')->numeric()->placeholder('-'),
                        TextEntry::make('old_price_amount')->label('Ancien prix (XOF)')->numeric(),
                        TextEntry::make('new_price_amount')->label('Nouveau prix (XOF)')->numeric()->weight('bold'),
                        TextEntry::make('changed_at')->label('Changé le')->dateTime(),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),
            ]);
    }
}
