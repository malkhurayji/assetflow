<?php

namespace App\Policies;

use App\Models\AssetMovement;
use App\Models\User;

class AssetMovementPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, AssetMovement $assetMovement): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return $user->hasRole('IT Technician');
    }
}
