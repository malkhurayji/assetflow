<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $consumable->item_name }}</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if ($consumable->isLowStock())
                <div class="p-4 bg-red-50 text-red-700 rounded-md text-sm font-medium">
                    Low stock: {{ $consumable->current_quantity }} remaining (minimum {{ $consumable->minimum_quantity }})
                </div>
            @endif

            <div class="bg-white shadow-sm sm:rounded-lg p-6 grid grid-cols-2 gap-4 text-sm">
                <div><span class="text-gray-500">SKU:</span> {{ $consumable->sku }}</div>
                <div><span class="text-gray-500">Category:</span> {{ $consumable->category ?? '—' }}</div>
                <div><span class="text-gray-500">Current Quantity:</span> {{ $consumable->current_quantity }}</div>
                <div><span class="text-gray-500">Minimum Quantity:</span> {{ $consumable->minimum_quantity }}</div>
                <div><span class="text-gray-500">Maximum Quantity:</span> {{ $consumable->maximum_quantity ?? '—' }}</div>
                <div><span class="text-gray-500">Unit Cost:</span> {{ $consumable->cost !== null ? '$'.number_format($consumable->cost, 2) : '—' }}</div>
                <div><span class="text-gray-500">Supplier:</span> {{ $consumable->vendor?->name ?? '—' }}</div>
            </div>

            <a href="{{ route('consumables.index') }}" class="text-sm text-gray-600 hover:underline">&larr; Back to Consumables</a>
        </div>
    </div>
</x-app-layout>
