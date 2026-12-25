@php($repairTicket = $repairTicket ?? null)

<div>
    <x-input-label for="issue" value="Issue" />
    <textarea id="issue" name="issue" rows="3" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required autofocus>{{ old('issue', $repairTicket?->issue) }}</textarea>
    <x-input-error :messages="$errors->get('issue')" class="mt-2" />
</div>

<div class="grid grid-cols-2 gap-4">
    <div>
        <x-input-label for="status" value="Status" />
        <select id="status" name="status" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
            @foreach ($statuses as $status)
                <option value="{{ $status->value }}" @selected(old('status', $repairTicket?->status?->value ?? 'open') === $status->value)>{{ $status->label() }}</option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('status')" class="mt-2" />
    </div>
    <div>
        <x-input-label for="vendor_id" value="Vendor" />
        <select id="vendor_id" name="vendor_id" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
            <option value="">— None —</option>
            @foreach ($vendors as $vendor)
                <option value="{{ $vendor->id }}" @selected(old('vendor_id', $repairTicket?->vendor_id) == $vendor->id)>{{ $vendor->name }}</option>
            @endforeach
        </select>
    </div>
</div>

<div>
    <x-input-label for="diagnosis" value="Diagnosis" />
    <textarea id="diagnosis" name="diagnosis" rows="2" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">{{ old('diagnosis', $repairTicket?->diagnosis) }}</textarea>
</div>

<div>
    <x-input-label for="resolution" value="Resolution" />
    <textarea id="resolution" name="resolution" rows="2" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">{{ old('resolution', $repairTicket?->resolution) }}</textarea>
</div>

<div class="grid grid-cols-2 gap-4">
    <div>
        <x-input-label for="cost" value="Cost" />
        <x-text-input id="cost" name="cost" type="number" step="0.01" class="mt-1 block w-full" value="{{ old('cost', $repairTicket?->cost) }}" />
    </div>
    <div>
        <x-input-label for="photo" value="Photo" />
        <input id="photo" name="photo" type="file" accept="image/*" class="mt-1 block w-full text-sm">
        <x-input-error :messages="$errors->get('photo')" class="mt-2" />
    </div>
</div>
