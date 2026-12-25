<?php

namespace App\Enums;

enum RepairStatus: string
{
    case Open = 'open';
    case WaitingParts = 'waiting_parts';
    case InProgress = 'in_progress';
    case Completed = 'completed';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::Open => 'Open',
            self::WaitingParts => 'Waiting Parts',
            self::InProgress => 'In Progress',
            self::Completed => 'Completed',
            self::Cancelled => 'Cancelled',
        };
    }

    public function badgeColor(): string
    {
        return match ($this) {
            self::Open => 'red',
            self::WaitingParts => 'amber',
            self::InProgress => 'blue',
            self::Completed => 'green',
            self::Cancelled => 'gray',
        };
    }

    public function isClosed(): bool
    {
        return in_array($this, [self::Completed, self::Cancelled], true);
    }
}
