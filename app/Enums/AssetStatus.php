<?php

namespace App\Enums;

enum AssetStatus: string
{
    case Available = 'available';
    case Assigned = 'assigned';
    case Repair = 'repair';
    case Reserved = 'reserved';
    case Lost = 'lost';
    case Disposed = 'disposed';
    case Retired = 'retired';

    public function label(): string
    {
        return match ($this) {
            self::Available => 'Available',
            self::Assigned => 'Assigned',
            self::Repair => 'Under Repair',
            self::Reserved => 'Reserved',
            self::Lost => 'Lost',
            self::Disposed => 'Disposed',
            self::Retired => 'Retired',
        };
    }

    public function badgeColor(): string
    {
        return match ($this) {
            self::Available => 'green',
            self::Assigned => 'blue',
            self::Repair => 'amber',
            self::Reserved => 'purple',
            self::Lost => 'red',
            self::Disposed, self::Retired => 'gray',
        };
    }
}
