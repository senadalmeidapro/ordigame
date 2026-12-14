<?php

namespace App\Console\Commands;

use App\Enums\Feedback\ReviewStatus;
use App\Models\Feedback\ProductReview;
use App\Models\Support\SupportTicket;
use App\Services\Notifications\AdminNotifier;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;

class SendAdminReminders extends Command
{
    protected $signature = 'admin:send-reminders';

    protected $description = 'Envoie aux administrateurs un rappel des taches en attente.';

    public function handle(AdminNotifier $notifier): int
    {
        $cacheKey = 'admin-reminders:'.now()->toDateString();

        if (Cache::has($cacheKey)) {
            $this->info('Les rappels ont deja ete envoyes aujourd hui.');

            return self::SUCCESS;
        }

        $pendingReviews = ProductReview::query()
            ->where('status', ReviewStatus::Pending->value)
            ->count();

        $unassignedTickets = SupportTicket::query()
            ->where('status', 'open')
            ->whereNull('assigned_to')
            ->count();

        if ($pendingReviews > 0) {
            $notifier->notifyPermission(
                permission: 'reviews.moderate',
                title: 'Avis en attente de moderation',
                body: $pendingReviews.' avis attendent une decision.',
                icon: 'heroicon-o-chat-bubble-left-right',
                color: 'warning',
            );
        }

        if ($unassignedTickets > 0) {
            $notifier->notifyPermission(
                permission: 'tickets.handle',
                title: 'Tickets de support non assignes',
                body: $unassignedTickets.' ticket(s) ouvert(s) sans assignation.',
                icon: 'heroicon-o-ticket',
                color: 'warning',
            );
        }

        if ($pendingReviews === 0 && $unassignedTickets === 0) {
            $this->info('Aucune tache en attente.');

            return self::SUCCESS;
        }

        Cache::put($cacheKey, true, now()->endOfDay());

        $this->info('Rappels envoyes : '.$pendingReviews.' avis en attente, '.$unassignedTickets.' tickets non assignes.');

        return self::SUCCESS;
    }
}
