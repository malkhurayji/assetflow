<?php

namespace App\Exports;

use App\Models\Asset;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class AssetsExport implements FromQuery, WithHeadings, WithMapping
{
    public function __construct(protected Builder $query) {}

    public function query(): Builder
    {
        return $this->query;
    }

    public function headings(): array
    {
        return [
            'Asset Tag', 'Serial Number', 'Hostname', 'Device Name', 'Category',
            'Manufacturer', 'Model', 'Status', 'Department', 'Vendor',
            'Assigned Employee', 'Purchase Date', 'Purchase Cost', 'Warranty Expiration',
            'Building', 'Floor', 'Room',
        ];
    }

    public function map($asset): array
    {
        /** @var Asset $asset */
        return [
            $asset->asset_tag,
            $asset->serial_number,
            $asset->hostname,
            $asset->device_name,
            $asset->category,
            $asset->manufacturer,
            $asset->model,
            $asset->status->label(),
            $asset->department?->name,
            $asset->vendor?->name,
            $asset->assignedEmployee?->name,
            $asset->purchase_date?->format('Y-m-d'),
            $asset->purchase_cost,
            $asset->warranty_expiration?->format('Y-m-d'),
            $asset->building,
            $asset->floor,
            $asset->room,
        ];
    }
}
