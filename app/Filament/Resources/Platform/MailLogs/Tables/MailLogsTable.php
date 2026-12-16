<?php

namespace App\Filament\Resources\Platform\MailLogs\Tables;

use Filament\Actions\ViewAction;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class MailLogsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('recipient')
                    ->searchable(),
                TextColumn::make('template')
                    ->searchable(),
                TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'sent' => 'success',
                        'failed' => 'danger',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'sent' => 'Envoyé',
                        'failed' => 'Échec',
                        'logged' => 'Journalisé',
                        default => $state,
                    }),
                TextColumn::make('provider_message_id')
                    ->searchable(),
                TextColumn::make('sent_at')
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
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options(['sent' => 'Envoyé', 'logged' => 'Journalisé', 'failed' => 'Échec']),
            ])
            ->recordActions([
                ViewAction::make(),
            ]);
    }
}
