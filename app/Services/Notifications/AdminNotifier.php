<?php

namespace App\Services\Notifications;

use App\Models\User;
use Filament\Notifications\Notification;

class AdminNotifier
{
    /**
     * @param  list<int|string|null>  $exceptUserIds
     */
    public function notifyPermission(
        string $permission,
        string $title,
        ?string $body = null,
        string $icon = 'heroicon-o-bell',
        string $color = 'success',
        array $exceptUserIds = [],
    ): void {
        $exceptUserIds = array_values(array_filter($exceptUserIds, fn ($id): bool => $id !== null));

        $recipients = User::query()
            ->permission($permission)
            ->when($exceptUserIds !== [], fn ($query) => $query->whereKeyNot($exceptUserIds))
            ->get();

        foreach ($recipients as $recipient) {
            $notification = Notification::make()
                ->title($title)
                ->icon($icon)
                ->color($color);

            if (filled($body)) {
                $notification->body($body);
            }

            $recipient->notifyNow($notification->toDatabase());
        }
    }
}
