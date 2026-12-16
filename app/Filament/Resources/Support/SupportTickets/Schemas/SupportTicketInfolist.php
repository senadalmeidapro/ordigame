<?php

namespace App\Filament\Resources\Support\SupportTickets\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class SupportTicketInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Demande')
                    ->description('Le sujet du client et le contexte de sa demande.')
                    ->schema([
                        TextEntry::make('subject')->label('Sujet')->columnSpanFull(),
                        TextEntry::make('user.display_name')->label('Client'),
                        TextEntry::make('order.id')->label('Commande associée')->placeholder('-'),
                        TextEntry::make('category')->label('Catégorie'),
                        TextEntry::make('status')->label('Statut')->badge(),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),
                Section::make('Prise en charge')
                    ->schema([
                        TextEntry::make('assigned_to')->label('Assigné à')->numeric()->placeholder('Non assigné'),
                        TextEntry::make('created_at')->label('Reçu le')->dateTime()->placeholder('-'),
                        TextEntry::make('updated_at')->label('Mis à jour le')->dateTime()->placeholder('-'),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),
            ]);
    }
}
