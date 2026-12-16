<?php

namespace App\Filament\Resources\Catalog\Categories\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class CategoryInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Catégorie')
                    ->description('Son nom et sa place dans le catalogue.')
                    ->schema([
                        TextEntry::make('name')->label('Nom'),
                        TextEntry::make('parent.name')
                            ->label('Groupe parent')
                            ->placeholder('Catégorie principale'),
                        TextEntry::make('slug')->label('Identifiant URL')->copyable(),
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
