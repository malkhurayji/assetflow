<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Dashboard') }}</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-9 gap-4">
                <x-stat-card label="Total Assets" :value="$cards['total']" />
                <x-stat-card label="Assigned" :value="$cards['assigned']" accent="text-blue-600" />
                <x-stat-card label="Available" :value="$cards['available']" accent="text-green-600" />
                <x-stat-card label="Under Repair" :value="$cards['repair']" accent="text-amber-600" />
                <x-stat-card label="Retired" :value="$cards['retired']" accent="text-gray-600" />
                <x-stat-card label="Warranty Expiring Soon" :value="$cards['warranty_expiring']" accent="text-amber-600" />
                <x-stat-card label="Missing Information" :value="$cards['missing_info']" accent="text-red-600" />
                <x-stat-card label="Repairs Waiting" :value="$cards['repairs_waiting']" accent="text-red-600" />
                <x-stat-card label="Low Stock Items" :value="$cards['low_stock']" accent="text-red-600" />
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <x-bar-list title="Assets by Department" :rows="$assetsByDepartment" />
                <x-bar-list title="Assets by Status" :rows="$assetsByStatus" />
                <x-bar-list title="Assets by Category" :rows="$assetsByCategory" />
                <x-bar-list title="Assets by Manufacturer" :rows="$assetsByManufacturer" />
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-sm font-medium text-gray-500 mb-4">Upcoming Warranty Expiration (90 days)</h3>
                    <ul class="divide-y divide-gray-200">
                        @forelse ($upcomingWarranty as $asset)
                            <li class="py-2 text-sm flex justify-between items-center">
                                <a href="{{ route('assets.show', $asset) }}" class="text-gray-900 hover:underline">{{ $asset->asset_tag }} - {{ $asset->device_name }}</a>
                                <span class="text-amber-600">{{ $asset->warranty_expiration->format('M j, Y') }}</span>
                            </li>
                        @empty
                            <li class="py-2 text-sm text-gray-500">Nothing expiring soon.</li>
                        @endforelse
                    </ul>
                </div>

                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-sm font-medium text-gray-500 mb-4">Recently Added Assets</h3>
                    <ul class="divide-y divide-gray-200">
                        @forelse ($recentAssets as $asset)
                            <li class="py-2 text-sm flex justify-between items-center">
                                <a href="{{ route('assets.show', $asset) }}" class="text-gray-900 hover:underline">{{ $asset->asset_tag }} - {{ $asset->device_name }}</a>
                                <x-status-badge :status="$asset->status" />
                            </li>
                        @empty
                            <li class="py-2 text-sm text-gray-500">No assets yet.</li>
                        @endforelse
                    </ul>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-sm font-medium text-gray-500 mb-4">Recent Maintenance</h3>
                    <ul class="divide-y divide-gray-200">
                        @forelse ($recentMaintenance as $record)
                            <li class="py-2 text-sm flex justify-between items-center">
                                <a href="{{ route('assets.show', $record->asset) }}" class="text-gray-900 hover:underline">{{ $record->asset->asset_tag }} - {{ $record->type }}</a>
                                <span class="text-gray-500">{{ $record->performed_at->format('M j, Y') }}</span>
                            </li>
                        @empty
                            <li class="py-2 text-sm text-gray-500">No maintenance recorded yet.</li>
                        @endforelse
                    </ul>
                </div>

                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-sm font-medium text-gray-500 mb-4">Repairs Waiting</h3>
                    <ul class="divide-y divide-gray-200">
                        @forelse ($openRepairTickets as $ticket)
                            <li class="py-2 text-sm flex justify-between items-center">
                                <a href="{{ route('assets.show', $ticket->asset) }}" class="text-gray-900 hover:underline truncate max-w-xs">{{ $ticket->asset->asset_tag }} - {{ $ticket->issue }}</a>
                                <x-status-badge :status="$ticket->status" />
                            </li>
                        @empty
                            <li class="py-2 text-sm text-gray-500">No open repair tickets.</li>
                        @endforelse
                    </ul>
                </div>
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="text-sm font-medium text-gray-500 mb-4">Recent Activity Feed</h3>
                <ul class="divide-y divide-gray-200">
                    @forelse ($recentActivity as $activity)
                        <li class="py-2 text-sm flex justify-between items-center">
                            <span class="text-gray-900">{{ $activity->causer?->name ?? 'System' }} {{ $activity->description }} {{ class_basename($activity->subject_type ?? '') }} #{{ $activity->subject_id }}</span>
                            <span class="text-gray-500">{{ $activity->created_at->diffForHumans() }}</span>
                        </li>
                    @empty
                        <li class="py-2 text-sm text-gray-500">No activity recorded yet.</li>
                    @endforelse
                </ul>
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="text-sm font-medium text-gray-500 mb-4">Low Stock Consumables</h3>
                <ul class="divide-y divide-gray-200">
                    @forelse ($lowStockConsumables as $item)
                        <li class="py-2 text-sm flex justify-between items-center">
                            <a href="{{ route('consumables.show', $item) }}" class="text-gray-900 hover:underline">{{ $item->item_name }} ({{ $item->sku }})</a>
                            <span class="text-red-600 font-medium">{{ $item->current_quantity }} / min {{ $item->minimum_quantity }}</span>
                        </li>
                    @empty
                        <li class="py-2 text-sm text-gray-500">All consumables are above minimum stock.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</x-app-layout>
