<?php

namespace App\Filament\Resources\Identity\Users\Schemas;

use App\Models\User;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class UserInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                ImageEntry::make('avatar_url')
                    ->label('Avatar')
                    ->state(fn (User $record): ?string => $record->getFilamentAvatarUrl())
                    ->circular()
                    ->size(96),
                TextEntry::make('display_name')->label('Nom complet'),
                TextEntry::make('username')->label('Nom d’utilisateur'),
                TextEntry::make('email')
                    ->label('Email address'),
                TextEntry::make('roles.name')
                    ->label('Roles')
                    ->listWithLineBreaks(),
                TextEntry::make('email_verified_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('two_factor_confirmed_at')
                    ->label('TOTP de l’espace client confirmé le')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('app_authentication_secret')
                    ->label('Application d’authentification admin')
                    ->formatStateUsing(fn (?string $state): string => filled($state) ? 'Configurée' : 'Non configurée'),
                TextEntry::make('has_email_authentication')
                    ->label('Code email admin')
                    ->formatStateUsing(fn (bool $state): string => $state ? 'Activé' : 'Désactivé'),
                TextEntry::make('status'),
                TextEntry::make('phone')
                    ->placeholder('-'),
            ]);
    }
}
