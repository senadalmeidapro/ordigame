<?php

namespace App\Filament\Resources\Identity\Users\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use App\Models\User;

class UsersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->searchable(),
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
