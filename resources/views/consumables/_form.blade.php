@php($consumable = $consumable ?? null)

<div class="grid grid-cols-2 gap-4">
    <div>
        <x-input-label for="item_name" value="Item Name" />
        <x-text-input id="item_name" name="item_name" type="text" list="consumable-name-options" class="mt-1 block w-full" value="{{ old('item_name', $consumable?->item_name) }}" required autofocus />
        <datalist id="consumable-name-options">
            @foreach (['Mouse', 'Keyboard', 'HDMI Cable', 'USB Cable', 'Ethernet Cable', 'Printer Toner', 'SSD', 'RAM', 'Adapters', 'DisplayPort Cable'] as $option)
                <option value="{{ $option }}"></option>
            @endforeach
        </datalist>
        <x-input-error :messages="$errors->get('item_name')" class="mt-2" />
    </div>
    <div>
        <x-input-label for="sku" value="SKU" />
        <x-text-input id="sku" name="sku" type="text" class="mt-1 block w-full" value="{{ old('sku', $consumable?->sku) }}" required />
        <x-input-error :messages="$errors->get('sku')" class="mt-2" />
    </div>
</div>

<div>
    <x-input-label for="category" value="Category" />
    <x-text-input id="category" name="category" type="text" class="mt-1 block w-full" value="{{ old('category', $consumable?->category) }}" />
    <x-input-error :messages="$errors->get('category')" class="mt-2" />
</div>

<div class="grid grid-cols-3 gap-4">
    <div>
        <x-input-label for="current_quantity" value="Current Quantity" />
        <x-text-input id="current_quantity" name="current_quantity" type="number" class="mt-1 block w-full" value="{{ old('current_quantity', $consumable?->current_quantity ?? 0) }}" required />
        <x-input-error :messages="$errors->get('current_quantity')" class="mt-2" />
    </div>
    <div>
        <x-input-label for="minimum_quantity" value="Minimum Quantity" />
        <x-text-input id="minimum_quantity" name="minimum_quantity" type="number" class="mt-1 block w-full" value="{{ old('minimum_quantity', $consumable?->minimum_quantity ?? 0) }}" required />
        <x-input-error :messages="$errors->get('minimum_quantity')" class="mt-2" />
    </div>
    <div>
        <x-input-label for="maximum_quantity" value="Maximum Quantity" />
        <x-text-input id="maximum_quantity" name="maximum_quantity" type="number" class="mt-1 block w-full" value="{{ old('maximum_quantity', $consumable?->maximum_quantity) }}" />
        <x-input-error :messages="$errors->get('maximum_quantity')" class="mt-2" />
    </div>
</div>

<div class="grid grid-cols-2 gap-4">
    <div>
        <x-input-label for="vendor_id" value="Supplier" />
        <select id="vendor_id" name="vendor_id" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
            <option value="">— None —</option>
            @foreach ($vendors as $vendor)
                <option value="{{ $vendor->id }}" @selected(old('vendor_id', $consumable?->vendor_id) == $vendor->id)>{{ $vendor->name }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <x-input-label for="cost" value="Unit Cost" />
        <x-text-input id="cost" name="cost" type="number" step="0.01" class="mt-1 block w-full" value="{{ old('cost', $consumable?->cost) }}" />
    </div>
</div>
