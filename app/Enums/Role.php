<?php

namespace App\Enums;

enum Role: string
{
    case Administrator = 'Administrator';
    case ItTechnician = 'IT Technician';
    case Manager = 'Manager';
    case ReadOnly = 'Read Only';

    public static function values(): array
    {
        return array_map(fn (self $role) => $role->value, self::cases());
    }
}
