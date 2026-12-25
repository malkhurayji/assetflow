@props(['label', 'value', 'accent' => 'text-gray-900'])

<div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-5 border border-gray-100">
    <div class="text-sm font-medium text-gray-500">{{ $label }}</div>
    <div class="mt-1 text-2xl font-semibold {{ $accent }}">{{ $value }}</div>
</div>
