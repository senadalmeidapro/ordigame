<?php

namespace App\Filament\Resources\Library\DownloadGrants\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class DownloadGrantInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Autorisation de téléchargement')
                    ->description('Le client, sa licence et le fichier concerné.')
                    ->schema([
                        TextEntry::make('licence.id')->label('Licence'),
                        TextEntry::make('productFile.id')->label('Fichier du jeu'),
                        TextEntry::make('user.display_name')->label('Client'),
                        TextEntry::make('issued_at')->label('Émise le')->dateTime(),
                        TextEntry::make('expires_at')->label('Expire le')->dateTime(),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),
                Section::make('Contexte de connexion')
                    ->schema([
                        TextEntry::make('ip_address')->label('Adresse IP')->placeholder('-')->copyable(),
                        TextEntry::make('user_agent')->label('Navigateur et appareil')->placeholder('-')->columnSpanFull(),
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
