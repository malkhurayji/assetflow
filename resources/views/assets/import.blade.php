<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Import Assets') }}</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8 space-y-4">
            @if (session('status'))
                <div class="p-4 bg-green-50 text-green-700 rounded-md text-sm">{{ session('status') }}</div>
            @endif

            @if (session('importFailures'))
                <div class="bg-white shadow-sm sm:rounded-lg p-4">
                    <h3 class="text-sm font-semibold text-red-700 mb-2">Rows skipped</h3>
                    <ul class="text-sm text-gray-700 space-y-1 max-h-64 overflow-y-auto">
                        @foreach (session('importFailures') as $failure)
                            <li>Row {{ $failure['row'] }}: {{ implode(', ', $failure['errors']) }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <p class="text-sm text-gray-600 mb-4">
                    Upload a CSV or Excel file with asset rows. Need the column layout?
                    <a href="{{ route('assets.import-template') }}" class="text-indigo-600 hover:underline">Download the template</a>.
                </p>

                <form method="POST" action="{{ route('assets.import') }}" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <div>
                        <input type="file" name="file" accept=".csv,.xlsx,.xls" required class="block w-full text-sm">
                        <x-input-error :messages="$errors->get('file')" class="mt-2" />
                    </div>
                    <div class="flex justify-end">
                        <x-primary-button>{{ __('Import') }}</x-primary-button>
                    </div>
                </form>
            </div>

            <a href="{{ route('assets.index') }}" class="text-sm text-gray-600 hover:underline">&larr; Back to Assets</a>
        </div>
    </div>
</x-app-layout>
