<?php

namespace App\Imports;

use App\Models\Asset;
use App\Models\Department;
use App\Models\Vendor;
use Maatwebsite\Excel\Concerns\Importable;
use Maatwebsite\Excel\Concerns\SkipsFailures;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class AssetsImport implements ToModel, WithHeadingRow, WithValidation, SkipsOnFailure
{
    use Importable, SkipsFailures;

    public int $imported = 0;

    public function model(array $row): ?Asset
    {
        $department = ! empty($row['department'])
            ? Department::firstOrCreate(['name' => trim($row['department'])])
            : null;

        $vendor = ! empty($row['vendor'])
            ? Vendor::firstOrCreate(['name' => trim($row['vendor'])])
            : null;

        $this->imported++;

        return new Asset([
            'asset_tag' => $row['asset_tag'],
            'serial_number' => $row['serial_number'] ?? null,
            'hostname' => $row['hostname'] ?? null,
            'device_name' => $row['device_name'] ?? null,
            'category' => $row['category'] ?? null,
            'manufacturer' => $row['manufacturer'] ?? null,
            'model' => $row['model'] ?? null,
            'cpu' => $row['cpu'] ?? null,
            'ram' => $row['ram'] ?? null,
            'storage' => $row['storage'] ?? null,
            'gpu' => $row['gpu'] ?? null,
            'operating_system' => $row['operating_system'] ?? null,
            'mac_address' => $row['mac_address'] ?? null,
            'ip_address' => $row['ip_address'] ?? null,
            'purchase_date' => $row['purchase_date'] ?? null,
            'purchase_cost' => $row['purchase_cost'] ?? null,
            'status' => $row['status'] ?? 'available',
            'department_id' => $department?->id,
            'vendor_id' => $vendor?->id,
            'building' => $row['building'] ?? null,
            'floor' => $row['floor'] ?? null,
            'room' => $row['room'] ?? null,
            'notes' => $row['notes'] ?? null,
        ]);
    }

    public function rules(): array
    {
        return [
            'asset_tag' => ['required', 'string', 'max:100', 'unique:assets,asset_tag'],
            'status' => ['nullable', 'in:available,assigned,repair,reserved,lost,disposed,retired'],
        ];
    }
}
