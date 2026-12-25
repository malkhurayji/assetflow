<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Reports') }}</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach ($catalog as $key => $title)
                    <a href="{{ route('reports.show', $key) }}" class="bg-white shadow-sm sm:rounded-lg p-5 hover:shadow-md transition block">
                        <h3 class="text-sm font-semibold text-gray-900">{{ $title }}</h3>
                        <p class="text-xs text-gray-500 mt-1">View, export to PDF or Excel</p>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</x-app-layout>
