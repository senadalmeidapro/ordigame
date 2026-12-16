<?php

namespace App\Filament\Resources\Payments\Payments\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class PaymentInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Transaction')
                    ->description('Le paiement associé et son résultat.')
                    ->schema([
                        TextEntry::make('order.id')->label('Commande'),
                        TextEntry::make('status')->label('Statut')->badge(),
                        TextEntry::make('provider')->label('Prestataire'),
                        TextEntry::make('method')->label('Mode de paiement'),
                        TextEntry::make('provider_reference')
                            ->label('Référence prestataire')
                            ->placeholder('-')
                            ->copyable(),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),
                Section::make('Montant et résultat')
                    ->schema([
                        TextEntry::make('amount')->label('Montant')->numeric(),
                        TextEntry::make('currency')->label('Devise'),
                        TextEntry::make('paid_at')->label('Payé le')->dateTime()->placeholder('-'),
                        TextEntry::make('failure_reason')
                            ->label('Motif d’échec')
                            ->placeholder('Aucun')
                            ->columnSpanFull(),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),
                Section::make('Historique')
                    ->schema([
                        TextEntry::make('created_at')->label('Créé le')->dateTime()->placeholder('-'),
                        TextEntry::make('updated_at')->label('Modifié le')->dateTime()->placeholder('-'),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),
            ]);
    }
}
