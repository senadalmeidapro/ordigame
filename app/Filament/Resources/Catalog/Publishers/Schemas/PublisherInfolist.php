<?php

namespace App\Filament\Resources\Catalog\Publishers\Schemas;

use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class PublisherInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Éditeur')
                    ->description('Identité et coordonnées de l’éditeur.')
                    ->schema([
                        ImageEntry::make('logo_storage_key')
                            ->label('Logo')
                            ->disk('public')
                            ->height(80),
                        TextEntry::make('name')->label('Nom'),
                        TextEntry::make('country')->label('Pays')->placeholder('-'),
                        TextEntry::make('contact_email')->label('Adresse e-mail')->placeholder('-')->copyable(),
                        TextEntry::make('description')
                            ->label('À propos')
                            ->placeholder('Aucune présentation renseignée')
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
