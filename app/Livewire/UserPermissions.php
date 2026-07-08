<?php

namespace App\Livewire;

use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
#[Title('Permisos de usuario')]
class UserPermissions extends Component
{
    use AuthorizesRequests;
    use WithPagination;

    public function mount(): void
    {
        $this->authorize('manage-user-permissions');
    }

    public function toggleCanCreatePlayerNotes(int $userId): void
    {
        $this->authorize('manage-user-permissions');

        $user = User::query()
            ->where('is_admin', false)
            ->findOrFail($userId);

        $user->update([
            'can_create_player_notes' => ! $user->can_create_player_notes,
        ]);
    }

    public function toggleCanCreatePlayers(int $userId): void
    {
        $this->authorize('manage-user-permissions');

        $user = User::query()
            ->where('is_admin', false)
            ->findOrFail($userId);

        $user->update([
            'can_create_players' => ! $user->can_create_players,
        ]);
    }

    public function render(): View
    {
        return view('livewire.user-permissions', [
            'users' => User::query()
                ->where('is_admin', false)
                ->orderBy('name')
                ->paginate(10),
        ]);
    }
}
