<?php

namespace App\Repositories;

use App\Contracts\Repositories\PlayerNoteRepositoryInterface;
use App\Models\PlayerNote;
use Illuminate\Support\Collection;

class PlayerNoteRepository implements PlayerNoteRepositoryInterface
{
    public function getNotesByPlayerId(int $playerId): Collection
    {
        return PlayerNote::query()
            ->with('author')
            ->where('player_id', $playerId)
            ->latest()
            ->get();
    }

    public function createNote(array $data): PlayerNote
    {
        return PlayerNote::create($data);
    }
}
