<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Catalog\Products\ProductResource;
use App\Filament\Resources\Commerce\Orders\OrderResource;
use App\Filament\Resources\Payments\Payments\PaymentResource;
use App\Filament\Resources\Platform\MailLogs\MailLogResource;
use App\Filament\Resources\Support\SupportTickets\SupportTicketResource;
use App\Models\Catalog\Product;
use App\Models\Commerce\Order;
use App\Models\Payments\Payment;
use App\Models\Platform\MailLog;
use App\Models\Support\SupportTicket;
use App\Services\Payments\PaymentAvailability;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class OperationalAlerts extends StatsOverviewWidget
{
    protected ?string $heading = 'À traiter';

    protected static ?int $sort = 2;

    public static function canView(): bool
    {
        return auth('admin')->user()?->hasAnyPermission([
            'orders.view', 'payments.view', 'tickets.view', 'catalog.view', 'mail_logs.view',
        ]) ?? false;
    }

    protected function getStats(): array
    {
        $user = auth('admin')->user();
        if (! $user) {
            return [];
        }

        $stats = [];
        if ($user->can('orders.view')) {
            $pendingOrders = Order::query()->where('status', 'pending')->count();
            $stats[] = Stat::make('Commandes en attente', $pendingOrders)
                ->icon(Heroicon::OutlinedShoppingBag)
                ->color($pendingOrders > 0 ? 'warning' : 'success')
                ->url(OrderResource::getUrl('index'));
        }
        if ($user->can('payments.view') && app(PaymentAvailability::class)->isEnabled()) {
            $failedPayments = Payment::query()->where('status', 'failed')->count();
            $stats[] = Stat::make('Paiements échoués', $failedPayments)
                ->icon(Heroicon::OutlinedCreditCard)
                ->color($failedPayments > 0 ? 'danger' : 'success')
                ->url(PaymentResource::getUrl('index'));
        }
        if ($user->can('tickets.view')) {
            $tickets = SupportTicket::query()->whereIn('status', ['open', 'pending'])->count();
            $stats[] = Stat::make('Tickets ouverts ou en attente', $tickets)
                ->icon(Heroicon::OutlinedChatBubbleLeftRight)
                ->color($tickets > 0 ? 'warning' : 'success')
                ->url(SupportTicketResource::getUrl('index'));
        }
        if ($user->can('catalog.view')) {
            $draftGames = Product::query()->where('status', 'draft')->count();
            $stats[] = Stat::make('Jeux en brouillon', $draftGames)
                ->description('À compléter ou à publier selon leur état')
                ->icon(Heroicon::OutlinedPuzzlePiece)
                ->color($draftGames > 0 ? 'info' : 'success')
                ->url(ProductResource::getUrl('index'));
        }
        if ($user->can('mail_logs.view')) {
            $failedEmails = MailLog::query()->where('status', 'failed')->count();
            $stats[] = Stat::make('Emails échoués', $failedEmails)
                ->icon(Heroicon::OutlinedEnvelope)
                ->color($failedEmails > 0 ? 'danger' : 'success')
                ->url(MailLogResource::getUrl('index'));
        }

        return $stats;
    }
}
