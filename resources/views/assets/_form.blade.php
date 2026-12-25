@php($asset = $asset ?? null)

<div>
    <h3 class="text-sm font-semibold text-gray-700 border-b pb-2 mb-4">Identification</h3>
    <div class="grid grid-cols-2 gap-4">
        <div>
            <x-input-label for="asset_tag" value="Asset Tag" />
            <x-text-input id="asset_tag" name="asset_tag" type="text" class="mt-1 block w-full" value="{{ old('asset_tag', $asset?->asset_tag) }}" required autofocus />
            <x-input-error :messages="$errors->get('asset_tag')" class="mt-2" />
        </div>
        <div>
            <x-input-label for="serial_number" value="Serial Number" />
            <x-text-input id="serial_number" name="serial_number" type="text" class="mt-1 block w-full" value="{{ old('serial_number', $asset?->serial_number) }}" />
            <x-input-error :messages="$errors->get('serial_number')" class="mt-2" />
        </div>
        <div>
            <x-input-label for="hostname" value="Hostname" />
            <x-text-input id="hostname" name="hostname" type="text" class="mt-1 block w-full" value="{{ old('hostname', $asset?->hostname) }}" />
        </div>
        <div>
            <x-input-label for="device_name" value="Device Name" />
            <x-text-input id="device_name" name="device_name" type="text" class="mt-1 block w-full" value="{{ old('device_name', $asset?->device_name) }}" />
        </div>
    </div>
</div>

<div>
    <h3 class="text-sm font-semibold text-gray-700 border-b pb-2 mb-4">Hardware</h3>
    <div class="grid grid-cols-2 gap-4">
        <div>
            <x-input-label for="category" value="Category" />
            <x-text-input id="category" name="category" type="text" list="category-options" class="mt-1 block w-full" value="{{ old('category', $asset?->category) }}" />
            <datalist id="category-options">
                @foreach (['Laptop', 'Desktop', 'Monitor', 'Printer', 'Server', 'Phone', 'Tablet', 'Networking'] as $option)
                    <option value="{{ $option }}"></option>
                @endforeach
            </datalist>
        </div>
        <div>
            <x-input-label for="manufacturer" value="Manufacturer" />
            <x-text-input id="manufacturer" name="manufacturer" type="text" class="mt-1 block w-full" value="{{ old('manufacturer', $asset?->manufacturer) }}" />
        </div>
        <div>
            <x-input-label for="model" value="Model" />
            <x-text-input id="model" name="model" type="text" class="mt-1 block w-full" value="{{ old('model', $asset?->model) }}" />
        </div>
        <div>
            <x-input-label for="operating_system" value="Operating System" />
            <x-text-input id="operating_system" name="operating_system" type="text" class="mt-1 block w-full" value="{{ old('operating_system', $asset?->operating_system) }}" />
        </div>
        <div>
            <x-input-label for="cpu" value="CPU" />
            <x-text-input id="cpu" name="cpu" type="text" class="mt-1 block w-full" value="{{ old('cpu', $asset?->cpu) }}" />
        </div>
        <div>
            <x-input-label for="ram" value="RAM" />
            <x-text-input id="ram" name="ram" type="text" class="mt-1 block w-full" value="{{ old('ram', $asset?->ram) }}" />
        </div>
        <div>
            <x-input-label for="storage" value="Storage" />
            <x-text-input id="storage" name="storage" type="text" class="mt-1 block w-full" value="{{ old('storage', $asset?->storage) }}" />
        </div>
        <div>
            <x-input-label for="gpu" value="GPU" />
            <x-text-input id="gpu" name="gpu" type="text" class="mt-1 block w-full" value="{{ old('gpu', $asset?->gpu) }}" />
        </div>
    </div>
</div>

<div>
    <h3 class="text-sm font-semibold text-gray-700 border-b pb-2 mb-4">Network</h3>
    <div class="grid grid-cols-2 gap-4">
        <div>
            <x-input-label for="mac_address" value="MAC Address" />
            <x-text-input id="mac_address" name="mac_address" type="text" class="mt-1 block w-full" value="{{ old('mac_address', $asset?->mac_address) }}" />
        </div>
        <div>
            <x-input-label for="ip_address" value="IP Address" />
            <x-text-input id="ip_address" name="ip_address" type="text" class="mt-1 block w-full" value="{{ old('ip_address', $asset?->ip_address) }}" />
            <x-input-error :messages="$errors->get('ip_address')" class="mt-2" />
        </div>
    </div>
</div>

<div>
    <h3 class="text-sm font-semibold text-gray-700 border-b pb-2 mb-4">Procurement</h3>
    <div class="grid grid-cols-2 gap-4">
        <div>
            <x-input-label for="purchase_date" value="Purchase Date" />
            <x-text-input id="purchase_date" name="purchase_date" type="date" class="mt-1 block w-full" value="{{ old('purchase_date', $asset?->purchase_date?->format('Y-m-d')) }}" />
        </div>
        <div>
            <x-input-label for="purchase_cost" value="Purchase Cost" />
            <x-text-input id="purchase_cost" name="purchase_cost" type="number" step="0.01" class="mt-1 block w-full" value="{{ old('purchase_cost', $asset?->purchase_cost) }}" />
        </div>
        <div>
            <x-input-label for="warranty_expiration" value="Warranty Expiration" />
            <x-text-input id="warranty_expiration" name="warranty_expiration" type="date" class="mt-1 block w-full" value="{{ old('warranty_expiration', $asset?->warranty_expiration?->format('Y-m-d')) }}" />
        </div>
        <div>
            <x-input-label for="vendor_id" value="Vendor" />
            <select id="vendor_id" name="vendor_id" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                <option value="">— None —</option>
                @foreach ($vendors as $vendor)
                    <option value="{{ $vendor->id }}" @selected(old('vendor_id', $asset?->vendor_id) == $vendor->id)>{{ $vendor->name }}</option>
                @endforeach
            </select>
        </div>
    </div>
</div>

<div>
    <h3 class="text-sm font-semibold text-gray-700 border-b pb-2 mb-4">Status &amp; Assignment</h3>
    <div class="grid grid-cols-2 gap-4">
        <div>
            <x-input-label for="status" value="Status" />
            <select id="status" name="status" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                @foreach ($statuses as $status)
                    <option value="{{ $status->value }}" @selected(old('status', $asset?->status?->value) === $status->value)>{{ $status->label() }}</option>
                @endforeach
            </select>
            <x-input-error :messages="$errors->get('status')" class="mt-2" />
        </div>
        <div>
            <x-input-label for="assigned_employee_id" value="Assigned Employee" />
            <select id="assigned_employee_id" name="assigned_employee_id" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                <option value="">— None —</option>
                @foreach ($employees as $employee)
                    <option value="{{ $employee->id }}" @selected(old('assigned_employee_id', $asset?->assigned_employee_id) == $employee->id)>{{ $employee->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <x-input-label for="department_id" value="Department" />
            <select id="department_id" name="department_id" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                <option value="">— None —</option>
                @foreach ($departments as $department)
                    <option value="{{ $department->id }}" @selected(old('department_id', $asset?->department_id) == $department->id)>{{ $department->name }}</option>
                @endforeach
            </select>
        </div>
    </div>
</div>

<div>
    <h3 class="text-sm font-semibold text-gray-700 border-b pb-2 mb-4">Location</h3>
    <div class="grid grid-cols-3 gap-4">
        <div>
            <x-input-label for="building" value="Building" />
            <x-text-input id="building" name="building" type="text" class="mt-1 block w-full" value="{{ old('building', $asset?->building) }}" />
        </div>
        <div>
            <x-input-label for="floor" value="Floor" />
            <x-text-input id="floor" name="floor" type="text" class="mt-1 block w-full" value="{{ old('floor', $asset?->floor) }}" />
        </div>
        <div>
            <x-input-label for="room" value="Room" />
            <x-text-input id="room" name="room" type="text" class="mt-1 block w-full" value="{{ old('room', $asset?->room) }}" />
        </div>
    </div>
</div>

<div>
    <h3 class="text-sm font-semibold text-gray-700 border-b pb-2 mb-4">Other</h3>
    <div>
        <x-input-label for="photo" value="Photo" />
        <input id="photo" name="photo" type="file" accept="image/*" class="mt-1 block w-full text-sm">
        <x-input-error :messages="$errors->get('photo')" class="mt-2" />
    </div>
    <div class="mt-4">
        <x-input-label for="notes" value="Notes" />
        <textarea id="notes" name="notes" rows="3" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">{{ old('notes', $asset?->notes) }}</textarea>
    </div>
</div>
