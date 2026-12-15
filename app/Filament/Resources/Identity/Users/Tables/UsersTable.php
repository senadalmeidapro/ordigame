<?php

namespace App\Filament\Resources\Identity\Users\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use App\Models\User;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class UsersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('avatar_url')
                    ->label('Avatar')
                    ->state(fn (User $record): ?string => $record->getFilamentAvatarUrl())
                    ->circular()
                    ->size(40),
                TextColumn::make('display_name')
                    ->label('Nom complet')
                    ->state(fn (User $record): string => $record->display_name),
                TextColumn::make('username')
                    ->label('Nom d’utilisateur'),
                TextColumn::make('email')
                    ->label('Adresse courriel')
                    ->searchable(),
                TextColumn::make('email_verified_at')
                    ->label('Courriel vérifié le')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('two_factor_confirmed_at')
                    ->label('TOTP espace client confirmé le')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('app_authenticator_status')
                    ->label('Application d’authentification admin')
                    ->state(fn (User $record): string => filled($record->getAppAuthenticationSecret()) ? 'Activée' : 'Désactivée')
                    ->badge()
                    ->color(fn (string $state): string => $state === 'Activée' ? 'success' : 'gray'),
                TextColumn::make('has_email_authentication')
                    ->label('Code email admin')
                    ->badge()
                    ->formatStateUsing(fn (bool $state): string => $state ? 'Activé' : 'Désactivé')
                    ->color(fn (bool $state): string => $state ? 'success' : 'gray'),
                TextColumn::make('status')
                    ->label('Statut')
                    ->searchable(),
                TextColumn::make('phone')
                    ->label('Téléphone')
                    ->searchable(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
