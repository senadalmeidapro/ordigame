<?php

namespace App\Filament\Resources\Catalog\Products\Schemas;

use App\Models\Catalog\Product;
use Filament\Forms\Components\RichEditor\RichContentRenderer;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\ViewEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ProductInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Fiche du jeu')
                    ->description('Les informations essentielles du catalogue.')
                    ->schema([
                        ImageEntry::make('cover')
                            ->label('Jaquette principale')
                            ->state(fn (Product $record): ?string => $record->getFirstMediaUrl('cover') ?: null)
                            ->imageHeight('580px')
                            ->imageWidth('387px')
                            ->extraImgAttributes(['style' => 'aspect-ratio:2 / 3;object-fit:contain;'])
                            ->columnSpan(1),
                        TextEntry::make('title')
                            ->label('Titre')
                            ->columnSpan(2),
                        TextEntry::make('type')
                            ->label('Type')
                            ->badge(),
                        TextEntry::make('status')
                            ->label('Statut')
                            ->badge(),
                        TextEntry::make('price_amount')
                            ->label('Prix de vente')
                            ->money('XOF'),
                        TextEntry::make('publisher.name')
                            ->label('Éditeur')
                            ->placeholder('Aucun éditeur associé'),
                        TextEntry::make('summary')
                            ->label('Accroche')
                            ->placeholder('Aucune accroche renseignée')
                            ->columnSpanFull(),
                    ])
                    ->columns(3)
                    ->columnSpanFull(),

                Section::make('Histoire et univers')
                    ->description('Le récit tel qu’il apparaît sur la fiche publique.')
                    ->schema([
                        ViewEntry::make('description')
                            ->label('Description')
                            ->view('filament.catalog.product-description', fn (Product $record): array => [
                                'descriptionHtml' => RichContentRenderer::make($record->description)
                                    ->fileAttachmentsDisk('public')
                                    ->fileAttachmentsVisibility('public')
                                    ->toHtml(),
                            ])
                            ->columnSpanFull(),
                    ])
                    ->columnSpanFull(),

                Section::make('Galerie et vidéos')
                    ->description('La jaquette, le trailer, les séquences de jeu et les artworks.')
                    ->schema([
                        ViewEntry::make('media_gallery')
                            ->label('Médias du jeu')
                            ->view('filament.catalog.product-media-preview', fn (Product $record): array => [
                                'trailer' => $record->getFirstMedia('trailers'),
                                'gameplays' => $record->getMedia('gameplay'),
                                'artworks' => $record->getMedia('artworks'),
                            ])
                            ->columnSpanFull(),
                    ])
                    ->columnSpanFull(),

                Section::make('Classement')
                    ->schema([
                        TextEntry::make('categories.name')
                            ->label('Catégories')
                            ->listWithLineBreaks()
                            ->placeholder('Aucune catégorie'),
                        TextEntry::make('genres.name')
                            ->label('Genres')
                            ->listWithLineBreaks()
                            ->placeholder('Aucun genre'),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),

                Section::make('Configuration requise')
                    ->description('Les spécifications sont séparées de la description éditoriale.')
                    ->schema([
                        RepeatableEntry::make('system_requirements')
                            ->label('Configurations par plateforme')
                            ->schema([
                                TextEntry::make('platform.name')
                                    ->label('Plateforme'),
                                TextEntry::make('tier')
                                    ->label('Niveau')
                                    ->badge(),
                                TextEntry::make('os_version')
                                    ->label('Système')
                                    ->placeholder('-'),
                                TextEntry::make('cpu')
                                    ->label('Processeur')
                                    ->placeholder('-'),
                                TextEntry::make('ram')
                                    ->label('Mémoire')
                                    ->placeholder('-'),
                                TextEntry::make('gpu')
                                    ->label('Carte graphique')
                                    ->placeholder('-'),
                                TextEntry::make('storage')
                                    ->label('Espace disque')
                                    ->placeholder('-'),
                            ])
                            ->columns(2)
                            ->placeholder('Aucune configuration renseignée')
                            ->columnSpanFull(),
                    ])
                    ->columnSpanFull(),

                Section::make('Publication et suivi')
                    ->schema([
                        TextEntry::make('published_at')
                            ->label('Date de publication')
                            ->dateTime()
                            ->placeholder('Non publié'),
                        TextEntry::make('slug')
                            ->label('Identifiant URL'),
                        TextEntry::make('primary_color')
                            ->label('Couleur principale')
                            ->badge()
                            ->placeholder('-'),
                        TextEntry::make('secondary_color')
                            ->label('Couleur secondaire')
                            ->badge()
                            ->placeholder('-'),
                        TextEntry::make('created_at')
                            ->label('Créé le')
                            ->dateTime()
                            ->placeholder('-'),
                        TextEntry::make('updated_at')
                            ->label('Modifié le')
                            ->dateTime()
                            ->placeholder('-'),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),
            ]);
    }
}
