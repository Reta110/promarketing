<?php

namespace App\Contracts\Repositories;

use App\Models\User;
use Illuminate\Support\Collection;

interface PlayerRepositoryInterface
{
    public function getPlayersByName(?string $name): Collection;

    public function countPlayers(): int;

    public function createPlayer(array $data): User;
}
