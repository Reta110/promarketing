<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                {{ $player->name }}
            </h2>
            <a href="{{ route('players.index') }}" class="text-sm text-indigo-600 hover:text-indigo-900">
                {{ __('Back to Players') }}
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="mb-4 rounded-md bg-green-50 p-4 text-sm text-green-700">
                    {{ session('status') }}
                </div>
            @endif

            <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <dl class="mb-6 grid gap-4 border-b border-gray-200 pb-6 sm:grid-cols-2 lg:grid-cols-4">
                        <div>
                            <dt class="text-sm font-medium text-gray-500">{{ __('Email') }}</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $player->email }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">{{ __('Gender') }}</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $player->genderLabel() ?? '—' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">{{ __('Age') }}</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $player->age ?? '—' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">{{ __('Sport') }}</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $player->sport ?? '—' }}</dd>
                        </div>
                    </dl>

                    <livewire:player-notes :player-id="$player->id" />
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
