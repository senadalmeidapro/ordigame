<?php

namespace App\Filament\Resources\Finance\LedgerEntries\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class LedgerEntryInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Mouvement financier')
                    ->schema([
                        TextEntry::make('type')->label('Type')->badge(),
                        TextEntry::make('amount')->label('Montant')->numeric(),
                        TextEntry::make('currency')->label('Devise'),
                        TextEntry::make('occurred_at')->label('Enregistré le')->dateTime(),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),
                Section::make('Origine et rapprochement')
                    ->schema([
                        TextEntry::make('order.id')->label('Commande')->placeholder('-'),
                        TextEntry::make('payment.id')->label('Paiement')->placeholder('-'),
                        TextEntry::make('refund.id')->label('Remboursement')->placeholder('-'),
                        TextEntry::make('reverses_id')->label('Écriture annulée')->numeric()->placeholder('-'),
                        TextEntry::make('description')->label('Détail')->columnSpanFull(),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),
            ]);
    }
}
