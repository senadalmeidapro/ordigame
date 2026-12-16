<?php

namespace App\Filament\Resources\Catalog\Genres\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class GenreInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Genre')
                    ->description('Le genre et son rattachement au catalogue.')
                    ->schema([
                        TextEntry::make('name')->label('Nom'),
                        TextEntry::make('parent.name')
                            ->label('Genre parent')
                            ->placeholder('Genre principal'),
                        TextEntry::make('slug')->label('Identifiant URL')->copyable(),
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
