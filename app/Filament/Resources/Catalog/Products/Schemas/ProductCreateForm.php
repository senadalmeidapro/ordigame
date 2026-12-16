<?php

namespace App\Filament\Resources\Catalog\Products\Schemas;

use App\Enums\Catalog\CoverFormat;
use App\Enums\Catalog\ProductFileKind;
use App\Enums\Catalog\ProductFileStatus;
use App\Enums\Catalog\ProductVersionStatus;
use App\Enums\Catalog\RequirementTier;
use App\Filament\Forms\Components\BuildFileUpload;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class ProductCreateForm
{
    public static function configure(Schema $schema): Schema
    {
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
                                Repeater::make('cover_variants')
                                    ->label('Formats dérivés de la jaquette principale')
                                    ->schema([
                                        Select::make('format')
                                            ->label('Format de jaquette')
                                            ->options(CoverFormat::variantOptions())
                                            ->live()
                                            ->required(),
                                        FileUpload::make('file')
                                            ->label('Image de jaquette dérivée')
                                            ->image()
                                            ->imagePreviewHeight(fn (Get $get): string => CoverFormat::tryFrom((string) $get('format'))?->previewHeight() ?? '260px')
                                            ->imageAspectRatio(fn (Get $get): ?string => CoverFormat::tryFrom((string) $get('format'))?->ratio())
                                            ->panelLayout('grid')
                                            ->acceptedFileTypes(fn (Get $get): array => CoverFormat::tryFrom((string) $get('format'))?->acceptedMimeTypes() ?? ['image/jpeg', 'image/png', 'image/webp', 'image/avif'])
                                            ->rules(fn (Get $get): array => CoverFormat::tryFrom((string) $get('format'))?->validationRules() ?? [])
                                            ->validationMessages(['dimensions' => 'L’image ne respecte pas les dimensions du format selectionne.'])
                                            ->disk('local')
                                            ->directory('product-media/cover-variants')
                                            ->visibility('private')
                                            ->required()
                                            ->columnSpanFull(),
                                    ])
                                    ->columns(2)
                                    ->collapsed()
                                    ->addActionLabel('Ajouter un format dérivé')
                                    ->dehydrated(false)
                                    ->columnSpanFull(),
                            ]),
                        Tab::make('Trailer')
                            ->schema([
                                Section::make('Vidéo officielle')
                                    ->description('Un seul trailer. Vidéo paysage 16:9 recommandée, idéalement 1920 × 1080.')
                                    ->schema([
                                        FileUpload::make('trailer_upload')
                                            ->label('Trailer du jeu')
                                            ->panelLayout('grid')
                                            ->acceptedFileTypes(['video/mp4', 'video/webm', 'video/quicktime'])
                                            ->openable()
                                            ->downloadable()
                                            ->disk('local')
                                            ->directory('product-media/trailers')
                                            ->visibility('private')
                                            ->required()
                                            ->dehydrated(false)
                                            ->columnSpanFull(),
                                    ])
                                    ->columnSpanFull(),
                            ]),
                        Tab::make('Gameplays')
                            ->schema([
                                Section::make('Séquences de gameplay')
                                    ->description('Importez une ou deux vidéos paysage 16:9, idéalement 1920 × 1080. Vous pouvez sélectionner plusieurs fichiers et les réordonner.')
                                    ->schema([
                                        FileUpload::make('gameplay_uploads')
                                            ->label('Vidéos de gameplay (1 à 2 fichiers)')
                                            ->multiple()
                                            ->minFiles(1)
                                            ->maxFiles(2)
                                            ->reorderable()
                                            ->panelLayout('grid')
                                            ->openable()
                                            ->downloadable()
                                            ->acceptedFileTypes(['video/mp4', 'video/webm', 'video/quicktime'])
                                            ->disk('local')
                                            ->directory('product-media/gameplay')
                                            ->visibility('private')
                                            ->required()
                                            ->dehydrated(false)
                                            ->columnSpanFull(),
                                    ])
                                    ->columnSpanFull(),
                            ]),
                        Tab::make('Artworks')
                            ->schema([
                                Section::make('Galerie d’artworks')
                                    ->description('Ajoutez une à six images paysage 16:9, idéalement 1920 × 1080. Les aperçus restent recadrés au même format.')
                                    ->schema([
                                        FileUpload::make('artwork_uploads')
                                            ->label('Visuels du jeu (1 à 6 images)')
                                            ->multiple()
                                            ->minFiles(1)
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
                                            ->required()
                                            ->dehydrated(false)
                                            ->columnSpanFull(),
                                    ])
                                    ->columnSpanFull(),
                            ]),
                        Tab::make('Configurations')
                            ->schema([
                                Repeater::make('systemRequirements')
                                    ->label('Configurations requises')
                                    ->relationship()
                                    ->schema([
                                        Select::make('platform_id')->label('Système')->relationship('platform', 'name')->searchable()->preload()->required(),
                                        Select::make('tier')->label('Niveau')->options(RequirementTier::class)->required(),
                                        TextInput::make('os_version')->label('Version du systeme'),
                                        TextInput::make('cpu')->label('Processeur'),
                                        TextInput::make('ram')->label('Mémoire vive'),
                                        TextInput::make('gpu')->label('Carte graphique'),
                                        TextInput::make('storage')->label('Espace disque'),
                                    ])
                                    ->columns(2)
                                    ->collapsed()
                                    ->addActionLabel('Ajouter une configuration')
                                    ->columnSpanFull(),
                            ]),
                        Tab::make('Médias complémentaires')
                            ->schema([
                                Repeater::make('complementary_media_uploads')
                                    ->label('Médias complémentaires (facultatifs)')
                                    ->schema([
                                        Select::make('collection_name')
                                            ->label('Type de média')
                                            ->options([
                                                'short_plays' => 'Short play',
                                                'videos' => 'Vidéo complémentaire',
                                                'extra_media' => 'Image ou vidéo complémentaire',
                                            ])
                                            ->live()
                                            ->required(),
                                        TextInput::make('name')->label('Nom affiché')->required(),
                                        FileUpload::make('file')
                                            ->label('Fichier média')
                                            ->disk('local')
                                            ->directory('product-media/extras')
                                            ->visibility('private')
                                            ->imagePreviewHeight('220px')
                                            ->imageAspectRatio(fn (Get $get): ?string => $get('collection_name') === 'extra_media' ? '16 / 9' : null)
                                            ->panelLayout('grid')
                                            ->openable()
                                            ->downloadable()
                                            ->acceptedFileTypes(fn (Get $get): array => $get('collection_name') === 'extra_media'
                                                ? ['image/jpeg', 'image/png', 'image/webp', 'image/avif', 'video/mp4', 'video/webm', 'video/quicktime']
                                                : ['video/mp4', 'video/webm', 'video/quicktime'])
                                            ->required()
                                            ->columnSpanFull(),
                                    ])
                                    ->columns(2)
                                    ->collapsed()
                                    ->addActionLabel('Ajouter un média complémentaire')
                                    ->dehydrated(false)
                                    ->columnSpanFull(),
                            ]),
                        Tab::make('Fichiers')
                            ->schema([
                                Repeater::make('versions')
                                    ->label('Versions du jeu')
                                    ->relationship()
                                    ->schema([
                                        TextInput::make('version_number')
                                            ->label('Numero de version')
                                            ->required(),
                                        Select::make('status')
                                            ->label('Statut')
                                            ->options(ProductVersionStatus::class)
                                            ->default('draft')
                                            ->required(),
                                        DateTimePicker::make('released_at')
                                            ->label('Date de sortie'),
                                        Toggle::make('is_latest')
                                            ->label('Version actuelle')
                                            ->default(false),
                                        RichEditor::make('release_notes')
                                            ->label('Notes de version')
                                            ->columnSpanFull(),
                                        Repeater::make('files')
                                            ->label('Fichiers de cette version')
                                            ->relationship()
                                            ->schema([
                                                BuildFileUpload::make('storage_key')
                                                    ->label('Fichier du jeu — transfert reprenable')
                                                    ->filenameField('filename')
                                                    ->sizeField('size_bytes')
                                                    ->sha256Field('sha256'),
                                                Select::make('platform_id')
                                                    ->label('Systeme')
                                                    ->relationship('platform', 'name')
                                                    ->searchable()
                                                    ->preload(),
                                                Select::make('kind')
                                                    ->label('Type de fichier')
                                                    ->options(ProductFileKind::class)
                                                    ->required(),
                                                Select::make('status')
                                                    ->label('Statut du fichier')
                                                    ->options(ProductFileStatus::class)
                                                    ->default(ProductFileStatus::Uploaded->value)
                                                    ->required(),
                                                TextInput::make('size_bytes')->label('Taille (octets)')->numeric()->readOnly(),
                                                TextInput::make('sha256')->label('Empreinte SHA-256')->readOnly(),
                                            ])
                                            ->columns(2)
                                            ->collapsed()
                                            ->addActionLabel('Ajouter un fichier')
                                            ->columnSpanFull(),
                                    ])
                                    ->columns(2)
                                    ->collapsed()
                                    ->addActionLabel('Ajouter une version')
                                    ->columnSpanFull(),
                            ]),
                    ])
                    ->columnSpanFull(),
            ])
            ->columns(2);
    }
}
