<?php

namespace App\Console\Commands;

use App\Enums\RepairStatus;
use App\Models\Asset;
use App\Models\Consumable;
use App\Models\RepairTicket;
use App\Models\User;
use App\Notifications\AssetFlowNotification;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;

class CheckAssetNotifications extends Command
{
    protected $signature = 'assetflow:check-notifications';

    protected $description = 'Generate notifications for warranty expiry, low stock, overdue maintenance, and stale repair tickets';

    protected int $created = 0;

    public function handle(): int
    {
        $this->checkWarrantyExpiring();
        $this->checkLowStock();
        $this->checkMaintenanceDue();
        $this->checkRepairsWaiting();

        $this->info("Created {$this->created} notification(s).");

        return self::SUCCESS;
    }

    protected function recipients()
    {
        return User::whereHas('roles', fn ($query) => $query->whereIn('name', ['Administrator', 'IT Technician']))->get();
    }

    protected function alreadyNotified(string $url): bool
    {
        return DB::table('notifications')
            ->whereNull('read_at')
            ->where('data->url', $url)
            ->exists();
    }

    protected function notify(string $title, string $message, string $url, string $level = 'warning'): void
    {
        if ($this->alreadyNotified($url)) {
            return;
        }

        Notification::send($this->recipients(), new AssetFlowNotification($title, $message, $url, $level));
        $this->created++;
    }

    protected function checkWarrantyExpiring(): void
    {
        Asset::whereNotNull('warranty_expiration')
            ->whereBetween('warranty_expiration', [Carbon::today(), Carbon::today()->addDays(30)])
            ->each(function (Asset $asset) {
                $this->notify(
                    "Warranty expiring: {$asset->asset_tag}",
                    "{$asset->asset_tag} warranty expires {$asset->warranty_expiration->format('M j, Y')}.",
                    route('assets.show', $asset),
                );
            });
    }

    protected function checkLowStock(): void
    {
        Consumable::whereColumn('current_quantity', '<=', 'minimum_quantity')
            ->each(function (Consumable $item) {
                $this->notify(
                    "Low stock: {$item->item_name}",
                    "{$item->item_name} ({$item->sku}) is at {$item->current_quantity}, below the minimum of {$item->minimum_quantity}.",
                    route('consumables.show', $item),
                    'danger',
                );
            });
    }

    protected function checkMaintenanceDue(): void
    {
        Asset::whereNotIn('status', ['retired', 'disposed', 'lost'])
            ->whereDoesntHave('maintenanceRecords', fn ($query) => $query->where('performed_at', '>=', Carbon::today()->subDays(180)))
            ->each(function (Asset $asset) {
                $this->notify(
                    "Maintenance due: {$asset->asset_tag}",
                    "{$asset->asset_tag} has had no maintenance in the last 180 days.",
                    route('assets.show', $asset),
                );
            });
    }

    protected function checkRepairsWaiting(): void
    {
        RepairTicket::whereIn('status', [RepairStatus::Open->value, RepairStatus::WaitingParts->value])
            ->where('created_at', '<=', Carbon::now()->subDays(7))
            ->with('asset')
            ->each(function (RepairTicket $ticket) {
                if (! $ticket->asset) {
                    return;
                }

                $this->notify(
                    "Repair waiting: {$ticket->asset->asset_tag}",
                    "Repair ticket for {$ticket->asset->asset_tag} has been open for over a week.",
                    route('assets.show', $ticket->asset),
                    'danger',
                );
            });
    }
}
