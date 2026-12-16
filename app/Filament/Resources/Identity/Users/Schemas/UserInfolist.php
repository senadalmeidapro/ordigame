<?php

namespace App\Filament\Resources\Identity\Users\Schemas;

use App\Models\User;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class UserInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Profil')
                    ->description('Coordonnées et rôle de ce compte.')
                    ->schema([
                        ImageEntry::make('avatar_url')
                            ->label('Photo de profil')
                            ->state(fn (User $record): ?string => $record->getFilamentAvatarUrl())
                            ->circular()
                            ->size(96),
                        TextEntry::make('display_name')->label('Nom complet'),
                        TextEntry::make('username')->label('Nom d’utilisateur'),
                        TextEntry::make('email')->label('Adresse e-mail')->copyable(),
                        TextEntry::make('phone')->label('Téléphone')->placeholder('-'),
                        TextEntry::make('roles.name')->label('Rôles')->listWithLineBreaks(),
                        TextEntry::make('status')->label('Statut')->badge(),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),
                Section::make('Authentification et sécurité')
                    ->schema([
                        TextEntry::make('email_verified_at')
                            ->label('Adresse e-mail vérifiée le')
                            ->dateTime()
                            ->placeholder('Non vérifiée'),
                        TextEntry::make('two_factor_confirmed_at')
                            ->label('Confirmée le')
                            ->dateTime()
                            ->placeholder('Non configurée'),
                        TextEntry::make('app_authentication_secret')
                            ->label('Application d’authentification admin')
                            ->formatStateUsing(fn (?string $state): string => filled($state) ? 'Configurée' : 'Non configurée'),
                        TextEntry::make('has_email_authentication')
                            ->label('Code de connexion par e-mail')
                            ->formatStateUsing(fn (bool $state): string => $state ? 'Activé' : 'Désactivé'),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),
                Section::make('Historique du compte')
                    ->schema([
                        TextEntry::make('created_at')->label('Créé le')->dateTime()->placeholder('-'),
                        TextEntry::make('updated_at')->label('Modifié le')->dateTime()->placeholder('-'),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),
            ]);
    }
}
