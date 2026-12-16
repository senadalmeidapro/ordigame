<?php

namespace App\Filament\Resources\Catalog\SystemRequirements\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class SystemRequirementInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Jeu et plateforme')
                    ->schema([
                        TextEntry::make('product.title')->label('Jeu'),
                        TextEntry::make('platform.name')->label('Plateforme'),
                        TextEntry::make('tier')->label('Niveau de configuration')->badge(),
                        TextEntry::make('os_version')->label('Système d’exploitation')->placeholder('-'),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),
                Section::make('Composants requis')
                    ->description('Les besoins matériels pour exécuter le jeu.')
                    ->schema([
                        TextEntry::make('cpu')->label('Processeur')->placeholder('-'),
                        TextEntry::make('ram')->label('Mémoire vive')->placeholder('-'),
                        TextEntry::make('gpu')->label('Carte graphique')->placeholder('-'),
                        TextEntry::make('storage')->label('Espace disque')->placeholder('-'),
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
