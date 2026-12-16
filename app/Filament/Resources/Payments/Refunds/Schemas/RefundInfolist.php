<?php

namespace App\Filament\Resources\Payments\Refunds\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class RefundInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Demande de remboursement')
                    ->schema([
                        TextEntry::make('status')->label('Statut')->badge(),
                        TextEntry::make('amount')->label('Montant')->numeric(),
                        TextEntry::make('order.id')->label('Commande'),
                        TextEntry::make('payment.id')->label('Paiement'),
                        TextEntry::make('requested_by')->label('Demandé par')->numeric()->placeholder('-'),
                        TextEntry::make('approved_by')->label('Approuvé par')->numeric()->placeholder('-'),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),
                Section::make('Motif et traitement')
                    ->schema([
                        TextEntry::make('reason')->label('Motif')->columnSpanFull(),
                        TextEntry::make('provider_refund_reference')
                            ->label('Référence prestataire')
                            ->placeholder('-')
                            ->copyable(),
                        TextEntry::make('completed_at')->label('Terminé le')->dateTime()->placeholder('-'),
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
