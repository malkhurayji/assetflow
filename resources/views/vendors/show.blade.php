<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $vendor->name }}</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white shadow-sm sm:rounded-lg p-6 grid grid-cols-2 gap-4 text-sm">
                <div><span class="text-gray-500">Contact Person:</span> {{ $vendor->contact_person ?? '—' }}</div>
                <div><span class="text-gray-500">Phone:</span> {{ $vendor->phone ?? '—' }}</div>
                <div><span class="text-gray-500">Email:</span> {{ $vendor->email ?? '—' }}</div>
                <div><span class="text-gray-500">Website:</span> {{ $vendor->website ?? '—' }}</div>
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="text-sm font-medium text-gray-500 mb-3">Purchase History ({{ $vendor->assets->count() }} assets)</h3>
                <ul class="divide-y divide-gray-200">
                    @forelse ($vendor->assets as $asset)
                        <li class="py-2 text-sm flex justify-between items-center">
                            <a href="{{ route('assets.show', $asset) }}" class="text-gray-900 hover:underline">{{ $asset->asset_tag }} — {{ $asset->device_name }}</a>
                            <span class="text-gray-500">{{ $asset->purchase_date?->format('M j, Y') ?? '—' }}</span>
                        </li>
                    @empty
                        <li class="py-2 text-sm text-gray-500">No purchases recorded.</li>
                    @endforelse
                </ul>
            </div>

            <a href="{{ route('vendors.index') }}" class="text-sm text-gray-600 hover:underline">&larr; Back to Vendors</a>
        </div>
    </div>
</x-app-layout>
