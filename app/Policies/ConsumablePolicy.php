<?php

namespace App\Policies;

use App\Models\Consumable;
use App\Models\User;

class ConsumablePolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Consumable $consumable): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return $user->hasRole('IT Technician');
    }

    public function update(User $user, Consumable $consumable): bool
    {
        return $user->hasRole('IT Technician');
    }

    public function delete(User $user, Consumable $consumable): bool
    {
        return false;
    }
}
