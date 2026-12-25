<?php

namespace App\Policies;

use App\Models\RepairTicket;
use App\Models\User;

class RepairTicketPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, RepairTicket $repairTicket): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return $user->hasRole('IT Technician');
    }

    public function update(User $user, RepairTicket $repairTicket): bool
    {
        return $user->hasRole('IT Technician');
    }

    public function delete(User $user, RepairTicket $repairTicket): bool
    {
        return false;
    }
}
