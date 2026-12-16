<?php

namespace App\Filament\Resources\Catalog\Products\Schemas;

use App\Filament\Resources\Catalog\Products\RelationManagers\ProductCoverVariantsRelationManager;
use App\Filament\Resources\Catalog\Products\RelationManagers\ProductFilesRelationManager;
use App\Filament\Resources\Catalog\Products\RelationManagers\ProductMediaRelationManager;
use App\Filament\Resources\Catalog\Products\RelationManagers\ProductSystemRequirementsRelationManager;
use App\Models\Catalog\Product;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Placeholder;
use Filament\Schemas\Components\Livewire;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Illuminate\Support\HtmlString;

class ProductEditForm
{
    public static function configure(Schema $schema, Product $record, string $pageClass): Schema
    {
        $managerProperties = [
            'ownerRecord' => $record,
            'pageClass' => $pageClass,
        ];

        return $schema
            ->components([
                ...ProductForm::basicComponents(),
                Tabs::make('Jeu')
                    ->extraAttributes(['class' => 'ordigame-centered-tabs'])
                    ->tabs([
                        Tab::make('À propos')
                            ->schema(ProductForm::aboutComponents())
                            ->columns(2),
                        Tab::make('Jaquettes')
                            ->schema([
                                Livewire::make(ProductCoverVariantsRelationManager::class, $managerProperties),
                            ]),
                        Tab::make('Trailer')
                            ->schema([
                                Section::make('Trailer officiel')
                                    ->description('Un seul trailer par jeu. Vidéo paysage 16:9 recommandée, idéalement 1920 × 1080. Le remplacement ne touche pas aux autres médias.')
                                    ->schema([
                                        Placeholder::make('current_trailer')
                                            ->label('Fichier enregistré')
                                            ->content(fn (?Product $record): string => self::mediaSummary($record, 'trailers')),
                                        FileUpload::make('trailer_upload')
                                            ->label('Ajouter ou remplacer le trailer')
                                            ->panelLayout('grid')
                                            ->acceptedFileTypes(['video/mp4', 'video/webm', 'video/quicktime'])
                                            ->openable()
                                            ->downloadable()
                                            ->disk('local')
                                            ->directory('product-media/trailers')
                                            ->visibility('private')
                                            ->required(fn (?Product $record): bool => ! $record?->getFirstMedia('trailers'))
                                            ->dehydrated(false)
                                            ->columnSpanFull(),
                                    ])
                                    ->columnSpanFull(),
                            ]),
                        Tab::make('Gameplays')
                            ->schema([
                                Section::make('Séquences de gameplay')
                                    ->description('Une ou deux vidéos paysage 16:9 sont requises. Une sélection multiple remplace les gameplays actuels en une seule opération.')
                                    ->schema([
                                        Placeholder::make('current_gameplays')
                                            ->label('Fichiers enregistrés')
                                            ->content(fn (?Product $record): string => self::mediaSummary($record, 'gameplay')),
                                        FileUpload::make('gameplay_uploads')
                                            ->label('Remplacer les gameplays (1 à 2 vidéos)')
                                            ->multiple()
                                            ->minFiles(fn (?Product $record): ?int => $record?->getMedia('gameplay')->isEmpty() ? 1 : null)
                                            ->maxFiles(2)
                                            ->reorderable()
                                            ->panelLayout('grid')
                                            ->openable()
                                            ->downloadable()
                                            ->acceptedFileTypes(['video/mp4', 'video/webm', 'video/quicktime'])
                                            ->disk('local')
                                            ->directory('product-media/gameplay')
                                            ->visibility('private')
                                            ->nullable()
                                            ->required(fn (?Product $record): bool => $record?->getMedia('gameplay')->isEmpty() ?? true)
                                            ->dehydrated(false)
                                            ->columnSpanFull(),
                                    ])
                                    ->columnSpanFull(),
                            ]),
                        Tab::make('Artworks')
                            ->schema([
                                Section::make('Galerie d’artworks')
                                    ->description('Une à six images paysage 16:9. Réordonnez la sélection; les aperçus sont recadrés au même format.')
                                    ->schema([
                                        Placeholder::make('current_artworks')
                                            ->label('Fichiers enregistrés')
                                            ->content(fn (?Product $record): string => self::mediaSummary($record, 'artworks')),
                                        FileUpload::make('artwork_uploads')
                                            ->label('Remplacer les artworks (1 à 6 images)')
                                            ->multiple()
                                            ->minFiles(fn (?Product $record): ?int => $record?->getMedia('artworks')->isEmpty() ? 1 : null)
                                            ->maxFiles(6)
                                            ->reorderable()
                                            ->image()
                                            ->imagePreviewHeight('220px')
                                            ->imageAspectRatio('16 / 9')
                                            ->panelLayout('grid')
                                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp', 'image/avif'])
                                            ->disk('local')
                                            ->directory('product-media/artworks')
                                            ->visibility('private')
                                            ->nullable()
                                            ->required(fn (?Product $record): bool => $record?->getMedia('artworks')->isEmpty() ?? true)
                                            ->dehydrated(false)
                                            ->columnSpanFull(),
                                    ])
                                    ->columnSpanFull(),
                            ]),
                        Tab::make('Configurations')
                            ->schema([
                                Livewire::make(ProductSystemRequirementsRelationManager::class, $managerProperties),
                            ]),
                        Tab::make('Médias complémentaires')
                            ->schema([
                                Livewire::make(ProductMediaRelationManager::class, $managerProperties),
                            ]),
                        Tab::make('Fichiers')
                            ->schema([
                                Livewire::make(ProductFilesRelationManager::class, $managerProperties),
                            ]),
                    ])
                    ->columnSpanFull(),
            ])
            ->columns(2);
    }

    private static function mediaSummary(?Product $record, string $collection): string|HtmlString
    {
        if (! $record) {
            return 'Aucun média ajouté.';
        }

        $media = $record->getMedia($collection);

        if ($media->isEmpty()) {
            return 'Aucun média ajouté.';
        }

        if ($collection === 'artworks') {
            $previews = $media->map(fn ($item): string => sprintf(
                '<a class="og-admin-media-preview" href="%s" target="_blank" rel="noopener"><img src="%s" alt="%s"><span>%s</span></a>',
                e($item->getUrl()),
                e($item->getUrl()),
                e($item->name),
                e($item->name),
            ))->implode('');

            return new HtmlString(sprintf(
                '<div class="og-admin-media-preview-grid">%s</div><p class="og-admin-media-count">%d artwork(s) enregistré(s)</p>',
                $previews,
                $media->count(),
            ));
        }

        if (in_array($collection, ['trailers', 'gameplay'], true)) {
            $previews = $media->map(fn ($item): string => sprintf(
                '<article class="og-admin-video-preview"><video controls preload="metadata" playsinline><source src="%s" type="%s"></video><span>%s</span></article>',
                e($item->getUrl()),
                e($item->mime_type),
                e($item->name),
            ))->implode('');

            return new HtmlString(sprintf(
                '<div class="og-admin-video-preview-grid">%s</div><p class="og-admin-media-count">%d vidéo(s) · format paysage 16:9 recommandé</p>',
                $previews,
                $media->count(),
            ));
        }

        $files = $media->map(fn ($item): string => sprintf(
            '<a class="og-admin-media-file" href="%s" target="_blank" rel="noopener"><span>%s</span><span>Ouvrir</span></a>',
            e($item->getUrl()),
            e($item->name),
        ))->implode('');

        return new HtmlString(sprintf(
            '<div class="og-admin-media-file-list">%s</div><p class="og-admin-media-count">%d fichier(s) enregistré(s)</p>',
            $files,
            $media->count(),
        ));
    }
}
