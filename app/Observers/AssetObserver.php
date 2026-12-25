<?php

namespace App\Observers;

use App\Models\Asset;
use App\Models\User;
use App\Notifications\AssetFlowNotification;
use Illuminate\Support\Facades\Notification;

class AssetObserver
{
    public function created(Asset $asset): void
    {
        $this->notifyStaff(
            "New asset added: {$asset->asset_tag}",
            $asset->device_name ? "{$asset->device_name} was added to inventory." : 'A new asset was added to inventory.',
            route('assets.show', $asset),
        );
    }

    public function updated(Asset $asset): void
    {
        if (! $asset->wasChanged('assigned_employee_id') || ! $asset->assigned_employee_id) {
            return;
        }

        $employeeName = $asset->assignedEmployee?->name ?? 'an employee';

        $this->notifyStaff(
            "Asset assigned: {$asset->asset_tag}",
            "{$asset->asset_tag} was assigned to {$employeeName}.",
            route('assets.show', $asset),
        );
    }

    protected function notifyStaff(string $title, string $message, string $url): void
    {
        $recipients = User::whereHas('roles', fn ($query) => $query->whereIn('name', ['Administrator', 'IT Technician']))->get();

        Notification::send($recipients, new AssetFlowNotification($title, $message, $url));
    }
}
