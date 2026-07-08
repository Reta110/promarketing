<?php

namespace App\Livewire;

use App\Contracts\Repositories\PlayerRepositoryInterface;
use Illuminate\Contracts\View\View;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Jugadores')]
class PlayersIndex extends Component
{
    use AuthorizesRequests;

    public string $search = '';

    public bool $showCreateForm = false;

    public string $name = '';

    public string $email = '';

    public string $gender = '';

    public string $age = '';

    public string $sport = '';

    /**
     * @var array<string, list<string>>
     */
    protected array $rules = [
        'name' => ['required', 'string', 'max:255'],
        'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email'],
        'gender' => ['required', 'in:male,female'],
        'age' => ['required', 'integer', 'min:1', 'max:120'],
        'sport' => ['required', 'string', 'max:100'],
    ];

    public function render(PlayerRepositoryInterface $playerRepository): View
    {
        return view('livewire.players-index', [
            'players' => $playerRepository->getPlayersByName($this->search !== '' ? $this->search : null),
        ]);
    }

    public function toggleCreateForm(): void
    {
        $this->authorize('create-players');

        $this->showCreateForm = ! $this->showCreateForm;

        if (! $this->showCreateForm) {
            $this->reset(['name', 'email', 'gender', 'age', 'sport']);
            $this->resetValidation();
        }
    }

    public function createPlayer(PlayerRepositoryInterface $playerRepository): void
    {
        $this->authorize('create-players');

        $validated = $this->validate();

        $player = $playerRepository->createPlayer($validated);

        session()->flash('status', __('Player created successfully.'));

        $this->redirectRoute('players.show', $player, navigate: true);
    }
}
