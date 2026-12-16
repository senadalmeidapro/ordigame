<?php

namespace App\Filament\Resources\Catalog\ProductVersions\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ProductVersionInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Version du jeu')
                    ->schema([
                        TextEntry::make('product.title')->label('Jeu'),
                        TextEntry::make('version_number')->label('Numéro de version')->badge(),
                        TextEntry::make('status')->label('Statut')->badge(),
                        IconEntry::make('is_latest')->label('Dernière version')->boolean(),
                        TextEntry::make('released_at')->label('Mise à disposition le')->dateTime()->placeholder('-'),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),
                Section::make('Notes de version')
                    ->schema([
                        TextEntry::make('release_notes')->label('Modifications')->placeholder('Aucune note')->columnSpanFull(),
                    ])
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
