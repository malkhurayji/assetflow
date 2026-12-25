<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $asset->asset_tag }} - {{ $asset->device_name }}</h2>
            <x-status-badge :status="$asset->status" />
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('status'))
                <div class="p-4 bg-green-50 text-green-700 rounded-md text-sm">{{ session('status') }}</div>
            @endif

            @if ($asset->photo)
                <img src="{{ \Illuminate\Support\Facades\Storage::url($asset->photo) }}" alt="{{ $asset->device_name }}" class="rounded-lg max-h-64 object-cover">
            @endif

            <div class="flex flex-wrap gap-3">
                @can('create', App\Models\MaintenanceRecord::class)
                    <a href="{{ route('assets.maintenance-records.create', $asset) }}" class="inline-flex items-center px-3 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-50">Log Maintenance</a>
                @endcan
                @can('create', App\Models\RepairTicket::class)
                    <a href="{{ route('assets.repair-tickets.create', $asset) }}" class="inline-flex items-center px-3 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-50">Open Repair Ticket</a>
                @endcan
                @can('create', App\Models\AssetMovement::class)
                    <a href="{{ route('assets.movements.create', $asset) }}" class="inline-flex items-center px-3 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-50">Move Asset</a>
                @endcan
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg p-6 flex items-center gap-6">
                <img src="{{ route('assets.qr-code', $asset) }}" alt="QR code for {{ $asset->asset_tag }}" class="w-32 h-32 border border-gray-200 rounded">
                <div class="text-sm text-gray-600">
                    <p class="font-medium text-gray-900 mb-1">Asset QR Code</p>
                    <p class="mb-3">Scan to open this asset's profile, history, and warranty info.</p>
                    <a href="{{ route('assets.qr-code', $asset) }}" download="{{ $asset->asset_tag }}-qr.svg" class="text-indigo-600 hover:underline">Download SVG</a>
                </div>
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="text-sm font-semibold text-gray-700 border-b pb-2 mb-4">Identification</h3>
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 text-sm">
                    <div><span class="text-gray-500">Serial Number:</span> {{ $asset->serial_number ?? "N/A" }}</div>
                    <div><span class="text-gray-500">Hostname:</span> {{ $asset->hostname ?? "N/A" }}</div>
                    <div><span class="text-gray-500">Category:</span> {{ $asset->category ?? "N/A" }}</div>
                    <div><span class="text-gray-500">Manufacturer:</span> {{ $asset->manufacturer ?? "N/A" }}</div>
                    <div><span class="text-gray-500">Model:</span> {{ $asset->model ?? "N/A" }}</div>
                    <div><span class="text-gray-500">OS:</span> {{ $asset->operating_system ?? "N/A" }}</div>
                </div>
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="text-sm font-semibold text-gray-700 border-b pb-2 mb-4">Hardware and Network</h3>
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 text-sm">
                    <div><span class="text-gray-500">CPU:</span> {{ $asset->cpu ?? "N/A" }}</div>
                    <div><span class="text-gray-500">RAM:</span> {{ $asset->ram ?? "N/A" }}</div>
                    <div><span class="text-gray-500">Storage:</span> {{ $asset->storage ?? "N/A" }}</div>
                    <div><span class="text-gray-500">GPU:</span> {{ $asset->gpu ?? "N/A" }}</div>
                    <div><span class="text-gray-500">MAC Address:</span> {{ $asset->mac_address ?? "N/A" }}</div>
                    <div><span class="text-gray-500">IP Address:</span> {{ $asset->ip_address ?? "N/A" }}</div>
                </div>
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="text-sm font-semibold text-gray-700 border-b pb-2 mb-4">Procurement and Warranty</h3>
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 text-sm">
                    <div><span class="text-gray-500">Vendor:</span> {{ $asset->vendor?->name ?? "N/A" }}</div>
                    <div><span class="text-gray-500">Purchase Date:</span> {{ $asset->purchase_date?->format("M j, Y") ?? "N/A" }}</div>
                    <div><span class="text-gray-500">Purchase Cost:</span> {{ $asset->purchase_cost !== null ? "$".number_format($asset->purchase_cost, 2) : "N/A" }}</div>
                    <div><span class="text-gray-500">Current Book Value:</span> {{ $asset->currentBookValue() !== null ? "$".number_format($asset->currentBookValue(), 2)." (".$asset->depreciationPercent()."% depreciated)" : "N/A" }}</div>
                    <div><span class="text-gray-500">Warranty Expiration:</span> {{ $asset->warranty_expiration?->format("M j, Y") ?? "N/A" }}</div>
                    <div>
                        <span class="text-gray-500">Warranty Status:</span>
                        @if (is_null($asset->warranty_expiration))
                            N/A
                        @elseif ($asset->warrantyDaysRemaining() < 0)
                            <span class="text-red-600 font-medium">Expired</span>
                        @elseif ($asset->isWarrantyExpiringSoon())
                            <span class="text-amber-600 font-medium">{{ $asset->warrantyDaysRemaining() }} days remaining</span>
                        @else
                            <span class="text-green-600 font-medium">{{ $asset->warrantyDaysRemaining() }} days remaining</span>
                        @endif
                    </div>
                </div>
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="text-sm font-semibold text-gray-700 border-b pb-2 mb-4">Assignment and Location</h3>
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 text-sm">
                    <div><span class="text-gray-500">Assigned Employee:</span> {{ $asset->assignedEmployee?->name ?? "N/A" }}</div>
                    <div><span class="text-gray-500">Department:</span> {{ $asset->department?->name ?? "N/A" }}</div>
                    <div><span class="text-gray-500">Building:</span> {{ $asset->building ?? "N/A" }}</div>
                    <div><span class="text-gray-500">Floor:</span> {{ $asset->floor ?? "N/A" }}</div>
                    <div><span class="text-gray-500">Room:</span> {{ $asset->room ?? "N/A" }}</div>
                </div>
            </div>

            @if ($asset->notes)
                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-sm font-semibold text-gray-700 border-b pb-2 mb-4">Notes</h3>
                    <p class="text-sm text-gray-700">{{ $asset->notes }}</p>
                </div>
            @endif

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <div class="flex justify-between items-center border-b pb-2 mb-4">
                    <h3 class="text-sm font-semibold text-gray-700">Maintenance History</h3>
                    <a href="{{ route('assets.maintenance-records.index', $asset) }}" class="text-xs text-gray-500 hover:underline">View all</a>
                </div>
                <ul class="divide-y divide-gray-200">
                    @forelse ($asset->maintenanceRecords->take(5) as $record)
                        <li class="py-2 text-sm flex justify-between items-center">
                            <span class="text-gray-900">{{ $record->type }} - {{ $record->performed_at->format("M j, Y") }}</span>
                            <span class="text-gray-500">{{ $record->technician?->name ?? "N/A" }}</span>
                        </li>
                    @empty
                        <li class="py-2 text-sm text-gray-500">No maintenance recorded yet.</li>
                    @endforelse
                </ul>
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <div class="flex justify-between items-center border-b pb-2 mb-4">
                    <h3 class="text-sm font-semibold text-gray-700">Repair Tickets</h3>
                    <a href="{{ route('assets.repair-tickets.index', $asset) }}" class="text-xs text-gray-500 hover:underline">View all</a>
                </div>
                <ul class="divide-y divide-gray-200">
                    @forelse ($asset->repairTickets->take(5) as $ticket)
                        <li class="py-2 text-sm flex justify-between items-center">
                            <span class="text-gray-900 truncate max-w-sm">{{ $ticket->issue }}</span>
                            <x-status-badge :status="$ticket->status" />
                        </li>
                    @empty
                        <li class="py-2 text-sm text-gray-500">No repair tickets yet.</li>
                    @endforelse
                </ul>
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <div class="flex justify-between items-center border-b pb-2 mb-4">
                    <h3 class="text-sm font-semibold text-gray-700">Movement History</h3>
                    <a href="{{ route('assets.movements.index', $asset) }}" class="text-xs text-gray-500 hover:underline">View all</a>
                </div>
                <ul class="divide-y divide-gray-200">
                    @forelse ($asset->movements->take(5) as $movement)
                        <li class="py-2 text-sm flex justify-between items-center">
                            <span class="text-gray-900">{{ $movement->from_location ?? "N/A" }} to {{ $movement->to_location ?? "N/A" }}</span>
                            <span class="text-gray-500">{{ $movement->moved_at->format("M j, Y") }}</span>
                        </li>
                    @empty
                        <li class="py-2 text-sm text-gray-500">No movements recorded yet.</li>
                    @endforelse
                </ul>
            </div>

            <div class="flex justify-between items-center">
                <a href="{{ route('assets.index') }}" class="text-sm text-gray-600 hover:underline">Back to Assets</a>
                @can('update', $asset)
                    <a href="{{ route('assets.edit', $asset) }}" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">Edit Asset</a>
                @endcan
            </div>
        </div>
    </div>
</x-app-layout>
