<?php

namespace App\Services;

use App\Enums\AssetStatus;
use App\Models\Asset;
use App\Models\Consumable;
use App\Models\Employee;
use App\Models\MaintenanceRecord;
use App\Models\RepairTicket;
use Illuminate\Support\Carbon;

class ReportService
{
    public static function catalog(): array
    {
        return [
            'assets-by-department' => 'Assets by Department',
            'warranty' => 'Warranty Report',
            'asset-value' => 'Asset Value Report',
            'assets-purchased-this-year' => 'Assets Purchased This Year',
            'maintenance-costs' => 'Maintenance Costs',
            'repair-costs' => 'Repair Costs',
            'inventory-summary' => 'Inventory Summary',
            'consumables' => 'Consumables Report',
            'employee-assets' => 'Employee Assets',
            'lost-assets' => 'Lost Assets',
        ];
    }

    public function build(string $key): array
    {
        $catalog = static::catalog();

        if (! isset($catalog[$key])) {
            abort(404);
        }

        $method = str_replace('-', '', ucwords($key, '-'));
        $method = lcfirst($method);

        return [
            'title' => $catalog[$key],
            ...$this->{$method}(),
        ];
    }

    protected function assetsByDepartment(): array
    {
        $rows = Asset::with('department')
            ->orderBy('department_id')
            ->get()
            ->map(fn (Asset $asset) => [
                $asset->department?->name ?? 'Unassigned',
                $asset->asset_tag,
                $asset->device_name,
                $asset->manufacturer,
                $asset->model,
                $asset->status->label(),
            ]);

        return [
            'headers' => ['Department', 'Asset Tag', 'Device', 'Manufacturer', 'Model', 'Status'],
            'rows' => $rows,
        ];
    }

    protected function warranty(): array
    {
        $rows = Asset::whereNotNull('warranty_expiration')
            ->orderBy('warranty_expiration')
            ->get()
            ->map(function (Asset $asset) {
                $days = $asset->warrantyDaysRemaining();
                $status = $days < 0 ? 'Expired' : ($asset->isWarrantyExpiringSoon() ? 'Expiring Soon' : 'Active');

                return [
                    $asset->asset_tag,
                    $asset->device_name,
                    $asset->warranty_expiration->format('Y-m-d'),
                    $days,
                    $status,
                ];
            });

        return [
            'headers' => ['Asset Tag', 'Device', 'Warranty Expiration', 'Days Remaining', 'Status'],
            'rows' => $rows,
        ];
    }

    protected function assetValue(): array
    {
        $rows = Asset::whereNotNull('purchase_cost')
            ->orderByDesc('purchase_cost')
            ->get()
            ->map(fn (Asset $asset) => [
                $asset->asset_tag,
                $asset->device_name,
                $asset->department?->name ?? 'Unassigned',
                $asset->purchase_date?->format('Y-m-d'),
                number_format((float) $asset->purchase_cost, 2),
                $asset->currentBookValue() !== null ? number_format($asset->currentBookValue(), 2) : '—',
            ]);

        return [
            'headers' => ['Asset Tag', 'Device', 'Department', 'Purchase Date', 'Purchase Cost', 'Current Book Value'],
            'rows' => $rows,
        ];
    }

    protected function assetsPurchasedThisYear(): array
    {
        $rows = Asset::whereNotNull('purchase_date')
            ->whereYear('purchase_date', Carbon::now()->year)
            ->orderBy('purchase_date')
            ->with('vendor')
            ->get()
            ->map(fn (Asset $asset) => [
                $asset->asset_tag,
                $asset->device_name,
                $asset->purchase_date->format('Y-m-d'),
                number_format((float) $asset->purchase_cost, 2),
                $asset->vendor?->name ?? '—',
            ]);

        return [
            'headers' => ['Asset Tag', 'Device', 'Purchase Date', 'Purchase Cost', 'Vendor'],
            'rows' => $rows,
        ];
    }

    protected function maintenanceCosts(): array
    {
        $rows = MaintenanceRecord::with(['asset', 'technician'])
            ->orderByDesc('performed_at')
            ->get()
            ->map(fn (MaintenanceRecord $record) => [
                $record->asset?->asset_tag,
                $record->type,
                $record->technician?->name ?? '—',
                $record->performed_at->format('Y-m-d'),
                $record->cost !== null ? number_format((float) $record->cost, 2) : '—',
            ]);

        return [
            'headers' => ['Asset Tag', 'Type', 'Technician', 'Date', 'Cost'],
            'rows' => $rows,
        ];
    }

    protected function repairCosts(): array
    {
        $rows = RepairTicket::with(['asset', 'vendor'])
            ->orderByDesc('created_at')
            ->get()
            ->map(fn (RepairTicket $ticket) => [
                $ticket->asset?->asset_tag,
                $ticket->issue,
                $ticket->status->label(),
                $ticket->vendor?->name ?? '—',
                $ticket->cost !== null ? number_format((float) $ticket->cost, 2) : '—',
            ]);

        return [
            'headers' => ['Asset Tag', 'Issue', 'Status', 'Vendor', 'Cost'],
            'rows' => $rows,
        ];
    }

    protected function inventorySummary(): array
    {
        $rows = collect(AssetStatus::cases())->map(function (AssetStatus $status) {
            $query = Asset::where('status', $status);

            return [
                $status->label(),
                (clone $query)->count(),
                number_format((float) (clone $query)->sum('purchase_cost'), 2),
            ];
        });

        return [
            'headers' => ['Status', 'Count', 'Total Value'],
            'rows' => $rows,
        ];
    }

    protected function consumables(): array
    {
        $rows = Consumable::with('vendor')
            ->orderBy('item_name')
            ->get()
            ->map(fn (Consumable $item) => [
                $item->item_name,
                $item->sku,
                $item->category,
                $item->current_quantity,
                $item->minimum_quantity,
                $item->vendor?->name ?? '—',
                $item->isLowStock() ? 'Yes' : 'No',
            ]);

        return [
            'headers' => ['Item', 'SKU', 'Category', 'Current Qty', 'Minimum Qty', 'Supplier', 'Low Stock'],
            'rows' => $rows,
        ];
    }

    protected function employeeAssets(): array
    {
        $rows = Employee::with(['department', 'assignedAssets'])
            ->orderBy('name')
            ->get()
            ->flatMap(fn (Employee $employee) => $employee->assignedAssets->isEmpty()
                ? [[$employee->name, $employee->department?->name ?? '—', '—', '—', '—']]
                : $employee->assignedAssets->map(fn (Asset $asset) => [
                    $employee->name,
                    $employee->department?->name ?? '—',
                    $asset->asset_tag,
                    $asset->device_name,
                    $asset->status->label(),
                ])
            );

        return [
            'headers' => ['Employee', 'Department', 'Asset Tag', 'Device', 'Status'],
            'rows' => $rows,
        ];
    }

    protected function lostAssets(): array
    {
        $rows = Asset::where('status', AssetStatus::Lost)
            ->with('department')
            ->get()
            ->map(fn (Asset $asset) => [
                $asset->asset_tag,
                $asset->device_name,
                $asset->department?->name ?? 'Unassigned',
                $asset->locationLabel(),
                $asset->purchase_cost !== null ? number_format((float) $asset->purchase_cost, 2) : '—',
            ]);

        return [
            'headers' => ['Asset Tag', 'Device', 'Department', 'Last Known Location', 'Purchase Cost'],
            'rows' => $rows,
        ];
    }
}
