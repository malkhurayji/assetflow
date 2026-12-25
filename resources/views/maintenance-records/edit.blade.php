<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Edit Maintenance Record') }} — {{ $asset->asset_tag }}</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form method="POST" action="{{ route('assets.maintenance-records.update', [$asset, $maintenanceRecord]) }}" enctype="multipart/form-data" class="space-y-5">
                    @csrf @method('PUT')
                    @include('maintenance-records._form', ['maintenanceRecord' => $maintenanceRecord])
                    <div class="flex justify-end">
                        <x-primary-button>{{ __('Save Changes') }}</x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
