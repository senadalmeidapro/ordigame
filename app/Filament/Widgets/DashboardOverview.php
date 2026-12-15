<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Catalog\Products\ProductResource;
use App\Filament\Resources\Commerce\Orders\OrderResource;
use App\Filament\Resources\Clients\ClientResource;
use App\Filament\Resources\Payments\Payments\PaymentResource;
use App\Filament\Resources\Support\SupportTickets\SupportTicketResource;
use App\Models\Catalog\Product;
use App\Models\Commerce\Order;
use App\Models\Library\DownloadGrant;
use App\Models\Payments\Payment;
use App\Models\Payments\Refund;
use App\Models\Support\SupportTicket;
use App\Models\User;
use App\Services\Payments\PaymentAvailability;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Database\Eloquent\Builder;

class DashboardOverview extends StatsOverviewWidget
{
    private const STAFF_ROLES = ['super_admin', 'catalog_manager', 'finance_manager', 'marketing_manager', 'support_agent'];

    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $user = auth('admin')->user();
        if (! $user) {
            return [];
        }

        $since = now()->subDays(29)->startOfDay();
        $stats = [];

        if ($user->can('finance.view')) {
            $paidOrders = Order::query()->where('status', 'paid')->where('paid_at', '>=', $since);
            $revenue = (clone $paidOrders)->sum('total_amount');
            $refundTotal = Refund::query()->where('status', 'completed')->where('completed_at', '>=', $since)->sum('amount');
            $paidOrderCount = (clone $paidOrders)->count();
            $stats[] = Stat::make('Chiffre d’affaires net · 30 jours', $this->money($revenue - $refundTotal))
                ->description('Commandes payées moins remboursements terminés')
                ->icon(Heroicon::OutlinedBanknotes)
                ->color('success')
                ->url(OrderResource::getUrl('index'));
            $stats[] = Stat::make('Panier moyen · 30 jours', $paidOrderCount > 0 ? $this->money((int) round($revenue / $paidOrderCount)) : '—')
                ->description('Moyenne des commandes payées')
                ->icon(Heroicon::OutlinedCalculator)
                ->color('info')
                ->url(OrderResource::getUrl('index'));
        }

        if ($user->can('orders.view')) {
            $paidOrderCount = Order::query()->where('status', 'paid')->where('paid_at', '>=', $since)->count();
            $stats[] = Stat::make('Commandes · 30 jours', Order::query()->where('created_at', '>=', $since)->count())
                ->description("{$paidOrderCount} payées · ".Order::query()->where('status', 'pending')->count().' en attente')
                ->icon(Heroicon::OutlinedShoppingBag)
                ->color('info')
                ->url(OrderResource::getUrl('index'));
        }

        if ($user->can('clients.view')) {
            $clientQuery = fn () => User::query()->whereDoesntHave('roles', fn (Builder $query) => $query->whereIn('name', self::STAFF_ROLES));
            $stats[] = Stat::make('Clients', $clientQuery()->count())
                ->description($clientQuery()->where('created_at', '>=', $since)->count().' nouveaux sur 30 jours')
                ->icon(Heroicon::OutlinedUsers)
                ->color('primary')
                ->url(ClientResource::getUrl('index'));
        }

        if ($user->can('catalog.view')) {
            $stats[] = Stat::make('Jeux au catalogue', Product::query()->count())
                ->description(Product::query()->where('status', 'published')->count().' publiés · '.Product::query()->where('status', 'draft')->count().' brouillons')
                ->icon(Heroicon::OutlinedPuzzlePiece)
                ->color('primary')
                ->url(ProductResource::getUrl('index'));
        }

        if ($user->can('payments.view')) {
            $paymentAvailability = app(PaymentAvailability::class);
            if ($paymentAvailability->isEnabled()) {
                $paymentCounts = Payment::query()->where('created_at', '>=', $since);
                $succeeded = (clone $paymentCounts)->where('status', 'succeeded')->count();
                $pending = (clone $paymentCounts)->where('status', 'pending')->count();
                $failed = (clone $paymentCounts)->where('status', 'failed')->count();
                $stats[] = Stat::make('Paiements · 30 jours', $succeeded)
                    ->description("{$pending} en attente · {$failed} échoués")
                    ->icon(Heroicon::OutlinedCreditCard)
                    ->color($failed > 0 ? 'warning' : 'success')
                    ->url(PaymentResource::getUrl('index'));
            } else {
                $stats[] = Stat::make('Paiements', 'Désactivés')
                    ->description($paymentAvailability->statusMessage())
                    ->icon(Heroicon::OutlinedCreditCard)
                    ->color('gray');
            }
        }

        if ($user->can('licenses.view')) {
            $downloads = DownloadGrant::query()->where('issued_at', '>=', $since)->count();
            $stats[] = Stat::make('Autorisations de téléchargement · 30 jours', $downloads)
                ->description('Liens de téléchargement émis, pas les téléchargements terminés')
                ->icon(Heroicon::OutlinedArrowDownTray)
                ->color('info');
        }

        if ($user->can('tickets.view')) {
            $openTickets = SupportTicket::query()->whereIn('status', ['open', 'pending'])->count();
            $stats[] = Stat::make('Tickets à traiter', $openTickets)
                ->description(SupportTicket::query()->where('status', 'open')->count().' ouverts · '.SupportTicket::query()->where('status', 'pending')->count().' en attente')
                ->icon(Heroicon::OutlinedChatBubbleLeftRight)
                ->color($openTickets > 0 ? 'warning' : 'success')
                ->url(SupportTicketResource::getUrl('index'));
        }

        return $stats;
    }

    private function money(int $amount): string
    {
        return number_format($amount, 0, ',', ' ').' XOF';
    }
}
