<?php

namespace App\Filament\Resources\Identity\Users\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('first_name')
                    ->label('Prénom')
                    ->required(),
                TextInput::make('last_name')
                    ->label('Nom')
                    ->required(),
                TextInput::make('username')
                    ->label('Nom d’utilisateur')
                    ->rules(['alpha_dash:ascii'])
                    ->maxLength(30)
                    ->unique(ignoreRecord: true)
                    ->required(),
                FileUpload::make('avatar_upload')
                    ->label('Avatar')
                    ->image()
                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp', 'image/avif'])
                    ->maxSize(2048)
                    ->disk('local')
                    ->directory('user-avatars')
                    ->visibility('private')
                    ->dehydrated(false)
                    ->helperText('Image JPEG, PNG, WebP ou AVIF, 2 Mo maximum.'),
                TextInput::make('email')
                    ->label('Adresse courriel')
                    ->email()
                    ->required(),
                TextInput::make('phone')
                    ->label('Telephone')
                    ->tel(),
                Select::make('status')
                    ->options(['active' => 'Actif', 'suspended' => 'Suspendu'])
                    ->required()
                    ->default('active'),
                Select::make('roles')
                    ->label('Roles')
                    ->multiple()
                    ->relationship('roles', 'name', fn ($query) => $query->whereIn('name', [
                        'super_admin', 'catalog_manager', 'finance_manager', 'marketing_manager', 'support_agent',
                    ]))
                    ->getOptionLabelFromRecordUsing(fn ($record): string => match ($record->name) {
                        'super_admin' => 'Super administrateur',
                        'catalog_manager' => 'Gestionnaire du catalogue',
                        'finance_manager' => 'Responsable financier',
                        'marketing_manager' => 'Responsable marketing',
                        'support_agent' => 'Support client',
                        default => $record->name,
                    })
                    ->searchable()
                    ->preload()
                    ->required(),
            ]);
    }
}
