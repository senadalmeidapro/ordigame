<?php

namespace App\Filament\Resources\Commerce\Orders\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class OrderInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Commande')
                    ->description('Le client, la référence et l’état de la commande.')
                    ->schema([
                        TextEntry::make('reference')
                            ->label('Référence')
                            ->copyable(),
                        TextEntry::make('status')
                            ->label('Statut')
                            ->badge(),
                        TextEntry::make('user.display_name')
                            ->label('Client'),
                        TextEntry::make('promotion.id')
                            ->label('Promotion')
                            ->placeholder('Aucune promotion'),
                        TextEntry::make('promotion_code_snapshot')
                            ->label('Code appliqué')
                            ->placeholder('-'),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),
                Section::make('Montants')
                    ->schema([
                        TextEntry::make('subtotal_amount')->label('Sous-total')->numeric(),
                        TextEntry::make('discount_amount')->label('Réduction')->numeric(),
                        TextEntry::make('tax_amount')->label('Taxes')->numeric(),
                        TextEntry::make('total_amount')->label('Total')->numeric()->weight('bold'),
                        TextEntry::make('currency')->label('Devise'),
                    ])
                    ->columns(3)
                    ->columnSpanFull(),
                Section::make('Échéances et historique')
                    ->schema([
                        TextEntry::make('expires_at')->label('Expire le')->dateTime()->placeholder('-'),
                        TextEntry::make('paid_at')->label('Payée le')->dateTime()->placeholder('-'),
                        TextEntry::make('created_at')->label('Créée le')->dateTime()->placeholder('-'),
                        TextEntry::make('updated_at')->label('Modifiée le')->dateTime()->placeholder('-'),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),
            ]);
    }
}
