<?php

namespace App\Filament\Resources\Catalog\ProductFiles\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ProductFileInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Fichier de jeu')
                    ->description('Version, plateforme et état du fichier distribué.')
                    ->schema([
                        TextEntry::make('product_version_id')->label('Version du jeu')->numeric(),
                        TextEntry::make('platform.name')->label('Plateforme')->placeholder('-'),
                        TextEntry::make('kind')->label('Type de fichier')->badge(),
                        TextEntry::make('status')->label('Statut')->badge(),
                        TextEntry::make('filename')->label('Nom du fichier')->copyable(),
                        TextEntry::make('size_bytes')->label('Taille (octets)')->numeric()->placeholder('-'),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),
                Section::make('Stockage et intégrité')
                    ->schema([
                        TextEntry::make('storage_key')->label('Chemin de stockage')->copyable()->columnSpanFull(),
                        TextEntry::make('sha256')->label('Empreinte SHA-256')->placeholder('-')->copyable()->columnSpanFull(),
                    ])
                    ->columnSpanFull(),
                Section::make('Historique')
                    ->schema([
                        TextEntry::make('created_at')->label('Ajouté le')->dateTime()->placeholder('-'),
                        TextEntry::make('updated_at')->label('Modifié le')->dateTime()->placeholder('-'),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),
            ]);
    }
}
