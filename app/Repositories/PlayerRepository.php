<?php

namespace App\Repositories;

use App\Contracts\Repositories\PlayerRepositoryInterface;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class PlayerRepository implements PlayerRepositoryInterface
{
    public function getPlayersByName(?string $name): Collection
    {
        return User::query()
            ->when($name, fn ($query) => $query->where('name', 'like', "%{$name}%"))
            ->when(Auth::id(), fn ($query) => $query->where('id', '!=', Auth::id()))
            ->orderBy('name')
            ->get();
    }

    public function countPlayers(): int
    {
        return User::query()
            ->when(Auth::id(), fn ($query) => $query->where('id', '!=', Auth::id()))
            ->count();
    }

    public function createPlayer(array $data): User
    {
        return User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'gender' => $data['gender'],
            'age' => $data['age'],
            'sport' => $data['sport'],
            'password' => Str::password(),
        ]);
    }
}
