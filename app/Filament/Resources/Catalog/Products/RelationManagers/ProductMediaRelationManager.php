<?php

namespace App\Filament\Resources\Catalog\Products\RelationManagers;

use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ProductMediaRelationManager extends RelationManager
{
    protected static string $relationship = 'media';

    protected static ?string $title = 'Médias complémentaires';

    protected static ?string $label = 'média complémentaire';

    protected static ?string $pluralLabel = 'médias complémentaires';

    /** @var list<string> */
    private const COMPLEMENTARY_COLLECTIONS = ['short_plays', 'videos', 'extra_media'];

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')
                ->label('Nom affiché')
                ->required(),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query): Builder => $query->whereIn('collection_name', self::COMPLEMENTARY_COLLECTIONS))
            ->columns([
                TextColumn::make('collection_name')
                    ->label('Type')
                    ->formatStateUsing(fn (string $state): string => self::mediaTypes()[$state] ?? $state)
                    ->badge()
                    ->sortable(),
                TextColumn::make('name')->label('Nom')->searchable()->sortable(),
                TextColumn::make('file_name')->label('Fichier'),
                TextColumn::make('mime_type')->label('Format'),
                TextColumn::make('size')
                    ->label('Taille')
                    ->formatStateUsing(fn (?int $state): string => $state === null ? '—' : number_format($state / 1048576, 2).' Mo'),
            ])
            ->headerActions([
                Action::make('uploadMedia')
                    ->label('Ajouter un média complémentaire')
                    ->schema([
                        TextInput::make('name')->label('Nom affiché')->required(),
                        Select::make('collection_name')
                            ->label('Type de média')
                            ->options(self::mediaTypes())
                            ->live()
                            ->required(),
                        FileUpload::make('file')
                            ->label('Fichier')
                            ->panelLayout('grid')
                            ->openable()
                            ->downloadable()
                            ->imagePreviewHeight('220px')
                            ->imageAspectRatio(fn (Get $get): ?string => $get('collection_name') === 'extra_media' ? '16 / 9' : null)
                            ->disk('local')
                            ->directory('product-media/extras')
                            ->visibility('private')
                            ->acceptedFileTypes(fn (Get $get): array => $get('collection_name') === 'extra_media'
                                ? [...self::imageMimeTypes(), ...self::videoMimeTypes()]
                                : self::videoMimeTypes())
                            ->required(),
                    ])
                    ->visible(fn (): bool => self::canManage())
                    ->action(function (array $data): void {
                        $this->getOwnerRecord()
                            ->addMediaFromDisk($data['file'], 'local')
                            ->usingName($data['name'])
                            ->toMediaCollection($data['collection_name']);
                    }),
            ])
            ->recordActions([
                EditAction::make()->visible(fn (): bool => self::canManage()),
                DeleteAction::make()->visible(fn (): bool => self::canManage()),
            ]);
    }

    private static function canManage(): bool
    {
        return auth('admin')->user()?->can('catalog.manage') === true;
    }

    /** @return list<string> */
    private static function imageMimeTypes(): array
    {
        return ['image/jpeg', 'image/png', 'image/webp', 'image/avif'];
    }

    /** @return list<string> */
    private static function videoMimeTypes(): array
    {
        return ['video/mp4', 'video/webm', 'video/quicktime'];
    }

    /** @return array<string, string> */
    private static function mediaTypes(): array
    {
        return [
            'short_plays' => 'Short play',
            'videos' => 'Vidéo complémentaire',
            'extra_media' => 'Image ou vidéo complémentaire',
        ];
    }

    public function isReadOnly(): bool
    {
        return parent::isReadOnly() || ! self::canManage();
    }
}
