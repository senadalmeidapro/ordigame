<?php

namespace App\Filament\Resources\Identity\Roles\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class RoleInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Rôle')
                    ->schema([
                        TextEntry::make('name')->label('Nom du rôle')->badge(),
                        TextEntry::make('guard_name')->label('Espace d’authentification'),
                        TextEntry::make('permissions.name')
                            ->label('Permissions accordées')
                            ->listWithLineBreaks()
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
