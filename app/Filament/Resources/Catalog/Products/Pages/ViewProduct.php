<?php

namespace App\Filament\Resources\Catalog\Products\Pages;

use App\Filament\Resources\Catalog\Products\ProductResource;
use App\Models\Catalog\Product;
use App\Services\Catalog\PublishProduct;
use App\Services\Notifications\AdminNotifier;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ViewRecord;

class ViewProduct extends ViewRecord
{
    protected static string $resource = ProductResource::class;

    public function getContentTabLabel(): ?string
    {
        return 'A propos';
    }

    public function hasCombinedRelationManagerTabsWithContent(): bool
    {
        return true;
    }

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
            Action::make('publish')
                ->label('Publier le jeu')
                ->requiresConfirmation()
                ->visible(fn (): bool => auth('admin')->user()?->can('catalog.manage') === true && $this->record->status->value !== 'published')
                ->action(function (): void {
                    $issues = app(PublishProduct::class)->publish($this->record);
                    if ($issues !== []) {
                        Notification::make()->title('Publication impossible')->body(implode("\n", $issues))->danger()->send();

                        return;
                    }
                    Notification::make()->title('Jeu publié')->success()->send();

                    $title = $this->record instanceof Product ? $this->record->title : 'Le jeu';

                    app(AdminNotifier::class)->notifyPermission(
                        permission: 'catalog.manage',
                        title: 'Jeu publié',
                        body: $title.' est maintenant visible dans le catalogue.',
                        icon: 'heroicon-o-rocket-launch',
                        exceptUserIds: [auth('admin')->id()],
                    );

                    $this->record->refresh();
                }),
        ];
    }
}
