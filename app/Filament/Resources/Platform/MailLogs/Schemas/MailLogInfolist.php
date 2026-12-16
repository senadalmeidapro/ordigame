<?php

namespace App\Filament\Resources\Platform\MailLogs\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class MailLogInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Envoi')
                    ->schema([
                        TextEntry::make('recipient')->label('Destinataire')->copyable(),
                        TextEntry::make('status')->label('Statut')->badge(),
                        TextEntry::make('template')->label('Modèle'),
                        TextEntry::make('provider_message_id')->label('Référence du prestataire')->placeholder('-')->copyable(),
                        TextEntry::make('sent_at')->label('Envoyé le')->dateTime()->placeholder('-'),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),
                Section::make('Échec et historique')
                    ->schema([
                        TextEntry::make('failure_reason')->label('Motif')->placeholder('Aucun')->columnSpanFull(),
                        TextEntry::make('created_at')->label('Créé le')->dateTime()->placeholder('-'),
                        TextEntry::make('updated_at')->label('Modifié le')->dateTime()->placeholder('-'),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),
            ]);
    }
}
