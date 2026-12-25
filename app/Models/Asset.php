<?php

namespace App\Models;

use App\Enums\AssetStatus;
use App\Observers\AssetObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

#[ObservedBy(AssetObserver::class)]
class Asset extends Model
{
    use HasFactory, SoftDeletes, LogsActivity;

    protected $fillable = [
        'asset_tag',
        'qr_code',
        'serial_number',
        'hostname',
        'device_name',
        'category',
        'manufacturer',
        'model',
        'cpu',
        'ram',
        'storage',
        'gpu',
        'operating_system',
        'mac_address',
        'ip_address',
        'purchase_date',
        'purchase_cost',
        'vendor_id',
        'warranty_expiration',
        'status',
        'assigned_employee_id',
        'department_id',
        'building',
        'floor',
        'room',
        'notes',
        'photo',
    ];

    protected function casts(): array
    {
        return [
            'purchase_date' => 'date',
            'warranty_expiration' => 'date',
            'purchase_cost' => 'decimal:2',
            'status' => AssetStatus::class,
        ];
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logFillable()
            ->logOnlyDirty()
            ->dontLogEmptyChanges()
            ->useLogName('asset');
    }

    public function vendor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class);
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function assignedEmployee(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'assigned_employee_id');
    }

    public function maintenanceRecords(): HasMany
    {
        return $this->hasMany(MaintenanceRecord::class)->latest('performed_at');
    }

    public function repairTickets(): HasMany
    {
        return $this->hasMany(RepairTicket::class)->latest();
    }

    public function movements(): HasMany
    {
        return $this->hasMany(AssetMovement::class)->latest('moved_at');
    }

    public function warrantyDaysRemaining(): ?int
    {
        if (! $this->warranty_expiration) {
            return null;
        }

        return now()->startOfDay()->diffInDays($this->warranty_expiration, false);
    }

    public function isWarrantyExpiringSoon(int $withinDays = 90): bool
    {
        $days = $this->warrantyDaysRemaining();

        return $days !== null && $days >= 0 && $days <= $withinDays;
    }

    public function currentBookValue(): ?float
    {
        if ($this->purchase_cost === null || $this->purchase_date === null) {
            return null;
        }

        $years = config('assetflow.depreciation_years', 4);
        $annualDepreciation = (float) $this->purchase_cost / max($years, 1);
        $yearsElapsed = $this->purchase_date->diffInDays(now()) / 365;

        return round(max(0, (float) $this->purchase_cost - ($annualDepreciation * $yearsElapsed)), 2);
    }

    public function depreciationPercent(): ?float
    {
        $bookValue = $this->currentBookValue();

        if ($bookValue === null || (float) $this->purchase_cost <= 0) {
            return null;
        }

        return round(100 - (($bookValue / (float) $this->purchase_cost) * 100), 1);
    }

    public function locationLabel(): string
    {
        $parts = array_filter([
            $this->department?->name,
            $this->building,
            $this->floor ? "Floor {$this->floor}" : null,
            $this->room,
        ]);

        return $parts === [] ? 'Unassigned' : implode(' / ', $parts);
    }
}
