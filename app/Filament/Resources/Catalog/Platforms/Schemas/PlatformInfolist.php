<?php

namespace App\Filament\Resources\Catalog\Platforms\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class PlatformInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Plateforme')
                    ->schema([
                        TextEntry::make('name')->label('Nom'),
                        TextEntry::make('code')->label('Code interne')->badge()->copyable(),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),
                Section::make('Historique')
                    ->schema([
                        TextEntry::make('created_at')->label('Créée le')->dateTime()->placeholder('-'),
                        TextEntry::make('updated_at')->label('Modifiée le')->dateTime()->placeholder('-'),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),
            ]);
    }
}
