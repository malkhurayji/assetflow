<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Move Asset') }} — {{ $asset->asset_tag }}</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <p class="text-sm text-gray-500 mb-4">Current location: <span class="font-medium text-gray-900">{{ $asset->locationLabel() }}</span></p>

                <form method="POST" action="{{ route('assets.movements.store', $asset) }}" class="space-y-5">
                    @csrf

                    <div>
                        <x-input-label for="department_id" value="New Department" />
                        <select id="department_id" name="department_id" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                            <option value="">— None —</option>
                            @foreach ($departments as $department)
                                <option value="{{ $department->id }}" @selected(old('department_id', $asset->department_id) == $department->id)>{{ $department->name }}</option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('department_id')" class="mt-2" />
                    </div>

                    <div class="grid grid-cols-3 gap-4">
                        <div>
                            <x-input-label for="building" value="Building" />
                            <x-text-input id="building" name="building" type="text" class="mt-1 block w-full" value="{{ old('building', $asset->building) }}" />
                        </div>
                        <div>
                            <x-input-label for="floor" value="Floor" />
                            <x-text-input id="floor" name="floor" type="text" class="mt-1 block w-full" value="{{ old('floor', $asset->floor) }}" />
                        </div>
                        <div>
                            <x-input-label for="room" value="Room" />
                            <x-text-input id="room" name="room" type="text" class="mt-1 block w-full" value="{{ old('room', $asset->room) }}" />
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <x-input-label for="moved_at" value="Date" />
                            <x-text-input id="moved_at" name="moved_at" type="date" class="mt-1 block w-full" value="{{ old('moved_at', now()->format('Y-m-d')) }}" required />
                            <x-input-error :messages="$errors->get('moved_at')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="reason" value="Reason" />
                            <x-text-input id="reason" name="reason" type="text" class="mt-1 block w-full" value="{{ old('reason') }}" />
                        </div>
                    </div>

                    <div>
                        <x-input-label for="notes" value="Notes" />
                        <textarea id="notes" name="notes" rows="3" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">{{ old('notes') }}</textarea>
                    </div>

                    <div class="flex justify-end">
                        <x-primary-button>{{ __('Record Movement') }}</x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
