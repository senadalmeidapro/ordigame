<?php

namespace App\Filament\Resources\Library\Licences\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class LicenceInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Licence de jeu')
                    ->description('Le client, le jeu et la commande à l’origine du droit d’accès.')
                    ->schema([
                        TextEntry::make('status')->label('Statut')->badge(),
                        TextEntry::make('user.display_name')->label('Client'),
                        TextEntry::make('product.title')->label('Jeu'),
                        TextEntry::make('orderItem.id')->label('Ligne de commande'),
                        TextEntry::make('issued_at')->label('Émise le')->dateTime(),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),
                Section::make('Révocation')
                    ->schema([
                        TextEntry::make('revoked_at')->label('Révoquée le')->dateTime()->placeholder('Non révoquée'),
                        TextEntry::make('revoked_reason')->label('Motif')->placeholder('-')->columnSpanFull(),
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
