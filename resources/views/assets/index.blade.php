<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Assets') }}</h2>
            <div class="flex gap-2">
                <a href="{{ route('assets.export', request()->query()) }}" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-50">
                    {{ __('Export') }}
                </a>
                @can('create', App\Models\Asset::class)
                    <a href="{{ route('assets.import-form') }}" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-50">
                        {{ __('Import') }}
                    </a>
                    <a href="{{ route('assets.create') }}" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                        {{ __('Add Asset') }}
                    </a>
                @endcan
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
            @if (session('status'))
                <div class="p-4 bg-green-50 text-green-700 rounded-md text-sm">{{ session('status') }}</div>
            @endif

            <form method="GET" class="bg-white shadow-sm sm:rounded-lg p-4 grid grid-cols-1 sm:grid-cols-5 gap-3">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search tag, hostname, serial, MAC/IP..." class="sm:col-span-2 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm">

                <select name="status" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm">
                    <option value="">All Statuses</option>
                    @foreach ($statuses as $status)
                        <option value="{{ $status->value }}" @selected(request('status') === $status->value)>{{ $status->label() }}</option>
                    @endforeach
                </select>

                <select name="department_id" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm">
                    <option value="">All Departments</option>
                    @foreach ($departments as $department)
                        <option value="{{ $department->id }}" @selected((string) request('department_id') === (string) $department->id)>{{ $department->name }}</option>
                    @endforeach
                </select>

                <div class="flex gap-2">
                    <button type="submit" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">Filter</button>
                    <a href="{{ route('assets.index') }}" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-50">Reset</a>
                </div>
            </form>

            <div x-data="{ selected: [], action: 'assign' }">
                @can('create', App\Models\Asset::class)
                    <div x-show="selected.length > 0" x-cloak class="bg-indigo-50 border border-indigo-200 rounded-lg p-4 mb-4">
                        <form method="POST" action="{{ route('assets.bulk') }}" @submit="if (action === 'delete' && !confirm('Delete ' + selected.length + ' asset(s)? This cannot be undone.')) { $event.preventDefault(); }">
                            @csrf
                            <template x-for="id in selected" :key="id">
                                <input type="hidden" name="ids[]" :value="id">
                            </template>

                            <div class="flex flex-wrap items-end gap-3">
                                <div class="text-sm text-gray-700 font-medium" x-text="selected.length + ' selected'"></div>

                                <div>
                                    <label class="block text-xs text-gray-500 mb-1">Action</label>
                                    <select name="action" x-model="action" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm">
                                        <option value="assign">Assign to Employee</option>
                                        <option value="update-status">Update Status</option>
                                        <option value="update-department">Update Department</option>
                                        <option value="delete">Delete</option>
                                    </select>
                                </div>

                                <div x-show="action === 'assign'" x-cloak>
                                    <label class="block text-xs text-gray-500 mb-1">Employee</label>
                                    <select name="employee_id" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm">
                                        <option value="">— Unassign —</option>
                                        @foreach ($employees as $employee)
                                            <option value="{{ $employee->id }}">{{ $employee->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div x-show="action === 'update-status'" x-cloak>
                                    <label class="block text-xs text-gray-500 mb-1">Status</label>
                                    <select name="status" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm">
                                        @foreach ($statuses as $status)
                                            <option value="{{ $status->value }}">{{ $status->label() }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div x-show="action === 'update-department'" x-cloak>
                                    <label class="block text-xs text-gray-500 mb-1">Department</label>
                                    <select name="department_id" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm">
                                        <option value="">— Unassign —</option>
                                        @foreach ($departments as $department)
                                            <option value="{{ $department->id }}">{{ $department->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <button type="submit" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">Apply</button>
                            </div>
                        </form>
                    </div>
                @endcan
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                @can('create', App\Models\Asset::class)
                                    <th class="px-6 py-3 w-10">
                                        <input type="checkbox" @click="selected = $el.checked ? [{{ $assets->pluck('id')->implode(',') }}] : []" class="rounded border-gray-300">
                                    </th>
                                @endcan
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Asset Tag</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Device</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Assigned To</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Department</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-3"></th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse ($assets as $asset)
                                <tr>
                                    @can('create', App\Models\Asset::class)
                                        <td class="px-6 py-4">
                                            <input type="checkbox" value="{{ $asset->id }}" x-model="selected" class="rounded border-gray-300">
                                        </td>
                                    @endcan
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                        <a href="{{ route('assets.show', $asset) }}" class="hover:underline">{{ $asset->asset_tag }}</a>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $asset->manufacturer }} {{ $asset->model }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $asset->assignedEmployee?->name ?? '—' }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $asset->department?->name ?? '—' }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm"><x-status-badge :status="$asset->status" /></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm space-x-3">
                                        @can('update', $asset)
                                            <a href="{{ route('assets.edit', $asset) }}" class="text-gray-600 hover:text-gray-900">Edit</a>
                                        @endcan
                                        @can('delete', $asset)
                                            <form action="{{ route('assets.destroy', $asset) }}" method="POST" class="inline" onsubmit="return confirm('Delete this asset?');">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:text-red-900">Delete</button>
                                            </form>
                                        @endcan
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="7" class="px-6 py-8 text-center text-sm text-gray-500">No assets match your filters.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div>{{ $assets->links() }}</div>
        </div>
    </div>
</x-app-layout>
