<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $employee->name }}</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white shadow-sm sm:rounded-lg p-6 grid grid-cols-2 gap-4 text-sm">
                <div><span class="text-gray-500">Employee ID:</span> {{ $employee->employee_id }}</div>
                <div><span class="text-gray-500">Department:</span> {{ $employee->department?->name ?? '—' }}</div>
                <div><span class="text-gray-500">Email:</span> {{ $employee->email ?? '—' }}</div>
                <div><span class="text-gray-500">Phone:</span> {{ $employee->phone ?? '—' }}</div>
                <div><span class="text-gray-500">Job Title:</span> {{ $employee->job_title ?? '—' }}</div>
                <div><span class="text-gray-500">Location:</span> {{ $employee->location ?? '—' }}</div>
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="text-sm font-medium text-gray-500 mb-3">Assigned Devices ({{ $employee->assignedAssets->count() }})</h3>
                <ul class="divide-y divide-gray-200">
                    @forelse ($employee->assignedAssets as $asset)
                        <li class="py-2 text-sm flex justify-between items-center">
                            <a href="{{ route('assets.show', $asset) }}" class="text-gray-900 hover:underline">{{ $asset->asset_tag }} — {{ $asset->device_name }}</a>
                            <x-status-badge :status="$asset->status" />
                        </li>
                    @empty
                        <li class="py-2 text-sm text-gray-500">No devices currently assigned.</li>
                    @endforelse
                </ul>
            </div>

            <a href="{{ route('employees.index') }}" class="text-sm text-gray-600 hover:underline">&larr; Back to Employees</a>
        </div>
    </div>
</x-app-layout>
