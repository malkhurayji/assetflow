@props(['title', 'rows'])

@php($max = max(1, $rows->max('total') ?? 1))

<div class="bg-white shadow-sm sm:rounded-lg p-6">
    <h3 class="text-sm font-medium text-gray-500 mb-4">{{ $title }}</h3>
    <div class="space-y-3">
        @forelse ($rows as $row)
            @php($label = data_get($row, 'label'))
            @php($total = data_get($row, 'total'))
            <div>
                <div class="flex justify-between text-xs text-gray-600 mb-1">
                    <span>{{ $label }}</span>
                    <span>{{ $total }}</span>
                </div>
                <div class="w-full bg-gray-100 rounded-full h-2">
                    <div class="bg-gray-700 h-2 rounded-full" style="width: {{ ($total / $max) * 100 }}%"></div>
                </div>
            </div>
        @empty
            <p class="text-sm text-gray-500">No data yet.</p>
        @endforelse
    </div>
</div>
