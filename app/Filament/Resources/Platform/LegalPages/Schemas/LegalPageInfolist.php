<?php

namespace App\Filament\Resources\Platform\LegalPages\Schemas;

use Filament\Forms\Components\RichEditor\RichContentRenderer;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\ViewEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class LegalPageInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Page juridique')
                    ->description('Informations de publication et de langue.')
                    ->schema([
                        TextEntry::make('title')->label('Titre'),
                        TextEntry::make('locale')->label('Langue')->badge(),
                        TextEntry::make('slug')->label('Identifiant URL')->copyable(),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),
                Section::make('Contenu')
                    ->schema([
                        ViewEntry::make('body')
                            ->label('Texte de la page')
                            ->view('filament.shared.rich-content', fn ($record): array => [
                                'contentHtml' => RichContentRenderer::make($record->body)
                                    ->fileAttachmentsDisk('public')
                                    ->fileAttachmentsVisibility('public')
                                    ->toHtml(),
                                'emptyMessage' => 'Cette page ne contient aucun texte.',
                            ])
                            ->columnSpanFull(),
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
