@php($maintenanceRecord = $maintenanceRecord ?? null)

<div class="grid grid-cols-2 gap-4">
    <div>
        <x-input-label for="type" value="Type" />
        <x-text-input id="type" name="type" type="text" list="maintenance-type-options" class="mt-1 block w-full" value="{{ old('type', $maintenanceRecord?->type) }}" required autofocus />
        <datalist id="maintenance-type-options">
            @foreach (['RAM Upgrade', 'SSD Upgrade', 'Windows Reinstallation', 'Cleaning', 'Battery Replacement', 'Screen Replacement', 'BIOS Update'] as $option)
                <option value="{{ $option }}"></option>
            @endforeach
        </datalist>
        <x-input-error :messages="$errors->get('type')" class="mt-2" />
    </div>
    <div>
        <x-input-label for="performed_at" value="Date Performed" />
        <x-text-input id="performed_at" name="performed_at" type="date" class="mt-1 block w-full" value="{{ old('performed_at', $maintenanceRecord?->performed_at?->format('Y-m-d') ?? now()->format('Y-m-d')) }}" required />
        <x-input-error :messages="$errors->get('performed_at')" class="mt-2" />
    </div>
</div>

<div class="grid grid-cols-2 gap-4">
    <div>
        <x-input-label for="technician_id" value="Technician" />
        <select id="technician_id" name="technician_id" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
            @foreach ($technicians as $technician)
                <option value="{{ $technician->id }}" @selected(old('technician_id', $maintenanceRecord?->technician_id ?? auth()->id()) == $technician->id)>{{ $technician->name }}</option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('technician_id')" class="mt-2" />
    </div>
    <div>
        <x-input-label for="cost" value="Cost" />
        <x-text-input id="cost" name="cost" type="number" step="0.01" class="mt-1 block w-full" value="{{ old('cost', $maintenanceRecord?->cost) }}" />
        <x-input-error :messages="$errors->get('cost')" class="mt-2" />
    </div>
</div>

<div>
    <x-input-label for="description" value="Description" />
    <textarea id="description" name="description" rows="3" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">{{ old('description', $maintenanceRecord?->description) }}</textarea>
    <x-input-error :messages="$errors->get('description')" class="mt-2" />
</div>

<div class="grid grid-cols-2 gap-4">
    <div>
        <x-input-label for="before_notes" value="Before Notes" />
        <textarea id="before_notes" name="before_notes" rows="3" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">{{ old('before_notes', $maintenanceRecord?->before_notes) }}</textarea>
    </div>
    <div>
        <x-input-label for="after_notes" value="After Notes" />
        <textarea id="after_notes" name="after_notes" rows="3" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">{{ old('after_notes', $maintenanceRecord?->after_notes) }}</textarea>
    </div>
</div>

<div>
    <x-input-label for="attachment" value="Attachment" />
    <input id="attachment" name="attachment" type="file" class="mt-1 block w-full text-sm">
    @if ($maintenanceRecord?->attachment)
        <p class="text-xs text-gray-500 mt-1">Current: <a href="{{ \Illuminate\Support\Facades\Storage::url($maintenanceRecord->attachment) }}" class="underline" target="_blank">view attachment</a></p>
    @endif
    <x-input-error :messages="$errors->get('attachment')" class="mt-2" />
</div>
