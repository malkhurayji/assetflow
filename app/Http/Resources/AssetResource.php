<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AssetResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'asset_tag' => $this->asset_tag,
            'serial_number' => $this->serial_number,
            'hostname' => $this->hostname,
            'device_name' => $this->device_name,
            'category' => $this->category,
            'manufacturer' => $this->manufacturer,
            'model' => $this->model,
            'cpu' => $this->cpu,
            'ram' => $this->ram,
            'storage' => $this->storage,
            'gpu' => $this->gpu,
            'operating_system' => $this->operating_system,
            'mac_address' => $this->mac_address,
            'ip_address' => $this->ip_address,
            'status' => $this->status->value,
            'status_label' => $this->status->label(),
            'purchase_date' => $this->purchase_date?->format('Y-m-d'),
            'purchase_cost' => $this->purchase_cost !== null ? (float) $this->purchase_cost : null,
            'current_book_value' => $this->currentBookValue(),
            'warranty_expiration' => $this->warranty_expiration?->format('Y-m-d'),
            'building' => $this->building,
            'floor' => $this->floor,
            'room' => $this->room,
            'notes' => $this->notes,
            'department_id' => $this->department_id,
            'department' => $this->whenLoaded('department', fn () => $this->department?->name),
            'vendor_id' => $this->vendor_id,
            'vendor' => $this->whenLoaded('vendor', fn () => $this->vendor?->name),
            'assigned_employee_id' => $this->assigned_employee_id,
            'assigned_employee' => $this->whenLoaded('assignedEmployee', fn () => $this->assignedEmployee?->name),
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
