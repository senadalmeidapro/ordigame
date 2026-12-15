<?php

namespace App\Filament\Widgets;

use App\Models\Platform\AuditLog;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class RecentAdminActivity extends TableWidget
{
    protected static ?int $sort = 6;

    protected int|string|array $columnSpan = 'full';

    public static function canView(): bool
    {
        return auth('admin')->user()?->can('audit.view') ?? false;
    }

    public function table(Table $table): Table
    {
        return $table
            ->heading('Activité administrative récente')
            ->query(AuditLog::query()->with('user')->latest('created_at'))
            ->columns([
                TextColumn::make('action')->label('Action')->searchable(),
                TextColumn::make('user.display_name')->label('Administrateur')->placeholder('Système'),
                TextColumn::make('subject_type')->label('Élément')->formatStateUsing(fn (?string $state): string => $state ? class_basename($state) : '—'),
                TextColumn::make('created_at')->label('Date')->dateTime('d/m/Y H:i')->sortable(),
            ])
            ->paginated([5, 10])
            ->defaultPaginationPageOption(5);
    }
}
