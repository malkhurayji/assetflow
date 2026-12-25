<?php

namespace App\Http\Requests;

use App\Enums\RepairStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class RepairTicketRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'vendor_id' => ['nullable', 'exists:vendors,id'],
            'status' => ['required', new Enum(RepairStatus::class)],
            'issue' => ['required', 'string'],
            'diagnosis' => ['nullable', 'string'],
            'resolution' => ['nullable', 'string'],
            'cost' => ['nullable', 'numeric', 'min:0'],
            'photo' => ['nullable', 'image', 'max:4096'],
        ];
    }
}
