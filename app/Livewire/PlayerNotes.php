<?php

namespace App\Livewire;

use App\Contracts\Repositories\PlayerNoteRepositoryInterface;
use Illuminate\Contracts\View\View;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Component;

class PlayerNotes extends Component
{
    use AuthorizesRequests;

    public int $playerId;

    public string $content = '';

    /**
     * @var array<string, list<string>>
     */
    protected array $rules = [
        'content' => ['required', 'string', 'max:500'],
    ];

    public function mount(int $playerId): void
    {
        $this->playerId = $playerId;
    }

    public function getRemainingCharactersProperty(): int
    {
        return 500 - strlen($this->content);
    }

    public function saveNote(PlayerNoteRepositoryInterface $playerNoteRepository): void
    {
        $this->authorize('create-player-notes');

        $validated = $this->validate();

        $playerNoteRepository->createNote([
            'player_id' => $this->playerId,
            'author_id' => auth()->id(),
            'content' => $validated['content'],
        ]);

        $this->reset('content');
    }

    public function render(PlayerNoteRepositoryInterface $playerNoteRepository): View
    {
        return view('livewire.player-notes', [
            'notes' => $playerNoteRepository->getNotesByPlayerId($this->playerId),
        ]);
    }
}
