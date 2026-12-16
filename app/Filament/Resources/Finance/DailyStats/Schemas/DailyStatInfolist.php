<?php

namespace App\Filament\Resources\Finance\DailyStats\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class DailyStatInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Résultats du jour')
                    ->description('Synthèse commerciale et activité pour cette journée.')
                    ->schema([
                        TextEntry::make('date')->label('Date')->date(),
                        TextEntry::make('orders')->label('Commandes')->numeric(),
                        TextEntry::make('revenue_amount')->label('Chiffre d’affaires (XOF)')->numeric(),
                        TextEntry::make('discount_amount')->label('Réductions (XOF)')->numeric(),
                        TextEntry::make('refund_amount')->label('Remboursements (XOF)')->numeric(),
                        TextEntry::make('new_customers')->label('Nouveaux clients')->numeric(),
                        TextEntry::make('downloads')->label('Téléchargements')->numeric(),
                    ])
                    ->columns(3)
                    ->columnSpanFull(),
                Section::make('Mise à jour des données')
                    ->schema([
                        TextEntry::make('created_at')->label('Créé le')->dateTime()->placeholder('-'),
                        TextEntry::make('updated_at')->label('Actualisé le')->dateTime()->placeholder('-'),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),
            ]);
    }
}
