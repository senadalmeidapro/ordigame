<?php

namespace App\Filament\Resources\Payments\PaymentEvents\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class PaymentEventInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Événement de paiement')
                    ->description('Résultat reçu du prestataire de paiement.')
                    ->schema([
                        TextEntry::make('payment.id')->label('Paiement associé')->placeholder('-'),
                        TextEntry::make('provider')->label('Prestataire'),
                        TextEntry::make('provider_event_id')->label('Identifiant de l’événement')->copyable(),
                        IconEntry::make('signature_valid')->label('Signature valide')->boolean(),
                        TextEntry::make('outcome')->label('Résultat')->badge(),
                        TextEntry::make('processed_at')->label('Traité le')->dateTime()->placeholder('-'),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),
                Section::make('Historique')
                    ->schema([
                        TextEntry::make('created_at')->label('Reçu le')->dateTime()->placeholder('-'),
                        TextEntry::make('updated_at')->label('Modifié le')->dateTime()->placeholder('-'),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),
            ]);
    }
}
