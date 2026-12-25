<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Repair Tickets') }} — {{ $asset->asset_tag }}</h2>
            @can('create', App\Models\RepairTicket::class)
                <a href="{{ route('assets.repair-tickets.create', $asset) }}" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                    {{ __('Open Ticket') }}
                </a>
            @endcan
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-4">
            @if (session('status'))
                <div class="p-4 bg-green-50 text-green-700 rounded-md text-sm">{{ session('status') }}</div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Opened</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Issue</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Vendor</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse ($tickets as $ticket)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $ticket->created_at->format('M j, Y') }}</td>
                                <td class="px-6 py-4 text-sm font-medium text-gray-900 max-w-xs truncate">{{ $ticket->issue }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $ticket->vendor?->name ?? '—' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm"><x-status-badge :status="$ticket->status" /></td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm">
                                    @can('update', $ticket)
                                        <a href="{{ route('assets.repair-tickets.edit', [$asset, $ticket]) }}" class="text-gray-600 hover:text-gray-900">Edit</a>
                                    @endcan
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-6 py-8 text-center text-sm text-gray-500">No repair tickets yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div>{{ $tickets->links() }}</div>
            <a href="{{ route('assets.show', $asset) }}" class="text-sm text-gray-600 hover:underline">&larr; Back to Asset</a>
        </div>
    </div>
</x-app-layout>
