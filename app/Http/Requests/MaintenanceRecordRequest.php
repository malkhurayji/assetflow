<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MaintenanceRecordRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'technician_id' => ['nullable', 'exists:users,id'],
            'type' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
            'before_notes' => ['nullable', 'string'],
            'after_notes' => ['nullable', 'string'],
            'cost' => ['nullable', 'numeric', 'min:0'],
            'performed_at' => ['required', 'date'],
            'attachment' => ['nullable', 'file', 'max:8192'],
        ];
    }
}
