<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $department->name }}</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <x-stat-card label="Total Assets" :value="$department->assets->count()" />
                <x-stat-card label="Employees" :value="$department->employees->count()" />
                <x-stat-card label="Asset Value" value="${{ number_format($assetValue, 2) }}" />
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="text-sm font-medium text-gray-500 mb-3">Employees</h3>
                <ul class="divide-y divide-gray-200">
                    @forelse ($department->employees as $employee)
                        <li class="py-2 text-sm flex justify-between">
                            <a href="{{ route('employees.show', $employee) }}" class="text-gray-900 hover:underline">{{ $employee->name }}</a>
                            <span class="text-gray-500">{{ $employee->job_title }}</span>
                        </li>
                    @empty
                        <li class="py-2 text-sm text-gray-500">No employees in this department.</li>
                    @endforelse
                </ul>
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="text-sm font-medium text-gray-500 mb-3">Assets</h3>
                <ul class="divide-y divide-gray-200">
                    @forelse ($department->assets as $asset)
                        <li class="py-2 text-sm flex justify-between items-center">
                            <a href="{{ route('assets.show', $asset) }}" class="text-gray-900 hover:underline">{{ $asset->asset_tag }} — {{ $asset->device_name }}</a>
                            <x-status-badge :status="$asset->status" />
                        </li>
                    @empty
                        <li class="py-2 text-sm text-gray-500">No assets in this department.</li>
                    @endforelse
                </ul>
            </div>

            <a href="{{ route('departments.index') }}" class="text-sm text-gray-600 hover:underline">&larr; Back to Departments</a>
        </div>
    </div>
</x-app-layout>
