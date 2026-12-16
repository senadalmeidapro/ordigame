<?php

namespace App\Filament\Resources\Commerce\Promotions\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class PromotionInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Offre')
                    ->description('Code promotionnel et valeur accordée.')
                    ->schema([
                        TextEntry::make('code')->label('Code')->badge()->copyable(),
                        IconEntry::make('is_active')->label('Active')->boolean(),
                        TextEntry::make('type')->label('Type'),
                        TextEntry::make('value')->label('Valeur')->numeric(),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),
                Section::make('Période et limites')
                    ->schema([
                        TextEntry::make('starts_at')->label('Commence le')->dateTime(),
                        TextEntry::make('ends_at')->label('Se termine le')->dateTime(),
                        TextEntry::make('max_uses')->label('Utilisations maximales')->numeric()->placeholder('Sans limite'),
                        TextEntry::make('max_uses_per_user')->label('Par client')->numeric(),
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
