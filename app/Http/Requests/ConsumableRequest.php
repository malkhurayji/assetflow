<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ConsumableRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $consumable = $this->route('consumable');

        return [
            'item_name' => ['required', 'string', 'max:255'],
            'sku' => ['required', 'string', 'max:100', Rule::unique('consumables', 'sku')->ignore($consumable)],
            'category' => ['nullable', 'string', 'max:100'],
            'current_quantity' => ['required', 'integer', 'min:0'],
            'minimum_quantity' => ['required', 'integer', 'min:0'],
            'maximum_quantity' => ['nullable', 'integer', 'gte:minimum_quantity'],
            'vendor_id' => ['nullable', 'exists:vendors,id'],
            'cost' => ['nullable', 'numeric', 'min:0'],
        ];
    }
}
