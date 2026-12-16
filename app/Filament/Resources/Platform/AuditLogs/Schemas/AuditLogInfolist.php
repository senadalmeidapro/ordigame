<?php

namespace App\Filament\Resources\Platform\AuditLogs\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class AuditLogInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Événement')
                    ->description('Action enregistrée dans le journal de sécurité.')
                    ->schema([
                        TextEntry::make('action')->label('Action')->badge(),
                        TextEntry::make('created_at')->label('Date et heure')->dateTime(),
                        TextEntry::make('actor_id')->label('Identifiant de l’auteur')->numeric()->placeholder('-'),
                        TextEntry::make('ip_address')->label('Adresse IP')->placeholder('-')->copyable(),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),
                Section::make('Élément concerné')
                    ->schema([
                        TextEntry::make('subject_type')->label('Type')->placeholder('-'),
                        TextEntry::make('subject_id')->label('Identifiant')->numeric()->placeholder('-'),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),
            ]);
    }
}
