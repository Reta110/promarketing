<div class="space-y-6">
    <div>
        <h2 class="text-lg font-semibold text-gray-900">{{ __('Player Notes') }}</h2>
    </div>

    <div class="space-y-4">
        @forelse ($notes as $note)
            <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm">
                <div class="mb-2 flex items-center justify-between text-sm text-gray-500">
                    <span class="font-medium text-gray-700">{{ $note->author->name }}</span>
                    <span>{{ $note->created_at->format('d/m/Y H:i') }}</span>
                </div>
                <p class="whitespace-pre-wrap text-gray-800">{{ $note->content }}</p>
            </div>
        @empty
            <p class="text-sm text-gray-500">{{ __('No notes yet for this player.') }}</p>
        @endforelse
    </div>

    @can('create-player-notes')
        <form wire:submit.prevent="saveNote" class="space-y-4 rounded-lg border border-gray-200 bg-white p-4 shadow-sm">
            <div>
                <label for="content" class="block text-sm font-medium text-gray-700">
                    {{ __('Add Note') }}
                </label>
                <textarea
                    id="content"
                    wire:model.live="content"
                    maxlength="500"
                    rows="4"
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                    placeholder="{{ __('Write an observation about this player...') }}"
                ></textarea>
                <p class="mt-1 text-sm text-gray-500">
                    {{ $this->remainingCharacters }} {{ __('characters remaining') }}
                </p>
                @error('content')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <x-primary-button type="submit">
                    {{ __('Save Note') }}
                </x-primary-button>
            </div>
        </form>
    @endcan
</div>
