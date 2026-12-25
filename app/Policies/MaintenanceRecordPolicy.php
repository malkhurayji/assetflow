<?php

namespace App\Policies;

use App\Models\MaintenanceRecord;
use App\Models\User;

class MaintenanceRecordPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, MaintenanceRecord $maintenanceRecord): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return $user->hasRole('IT Technician');
    }

    public function update(User $user, MaintenanceRecord $maintenanceRecord): bool
    {
        return $user->hasRole('IT Technician');
    }

    public function delete(User $user, MaintenanceRecord $maintenanceRecord): bool
    {
        return false;
    }
}
