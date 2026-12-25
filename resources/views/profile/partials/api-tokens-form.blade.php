<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900">{{ __('API Tokens') }}</h2>
        <p class="mt-1 text-sm text-gray-600">
            {{ __('Create personal access tokens to authenticate with the AssetFlow REST API.') }}
        </p>
    </header>

    @if (session('status') === 'api-token-created' && session('plainTextToken'))
        <div class="mt-4 p-4 bg-amber-50 border border-amber-200 rounded-md">
            <p class="text-sm font-medium text-amber-800 mb-1">Copy this token now &mdash; it won't be shown again.</p>
            <code class="block text-xs bg-white border border-amber-200 rounded p-2 break-all">{{ session('plainTextToken') }}</code>
        </div>
    @endif

    <form method="POST" action="{{ route('api-tokens.store') }}" class="mt-4 flex gap-3">
        @csrf
        <x-text-input name="name" type="text" placeholder="Token name (e.g. integration script)" class="flex-1" required />
        <x-primary-button>{{ __('Create Token') }}</x-primary-button>
    </form>

    <div class="mt-6 space-y-2">
        @forelse (auth()->user()->tokens as $token)
            <div class="flex justify-between items-center text-sm bg-gray-50 rounded-md px-3 py-2">
                <div>
                    <span class="font-medium text-gray-900">{{ $token->name }}</span>
                    <span class="text-gray-500 ml-2">
                        {{ $token->last_used_at ? 'Last used ' . $token->last_used_at->diffForHumans() : 'Never used' }}
                    </span>
                </div>
                <form method="POST" action="{{ route('api-tokens.destroy', $token->id) }}" onsubmit="return confirm('Revoke this token?');">
                    @csrf @method('DELETE')
                    <button type="submit" class="text-red-600 hover:text-red-900">Revoke</button>
                </form>
            </div>
        @empty
            <p class="text-sm text-gray-500">No API tokens yet.</p>
        @endforelse
    </div>
</section>
