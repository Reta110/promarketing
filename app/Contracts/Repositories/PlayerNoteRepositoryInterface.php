<?php

namespace App\Contracts\Repositories;

use App\Models\PlayerNote;
use Illuminate\Support\Collection;

interface PlayerNoteRepositoryInterface
{
    public function getNotesByPlayerId(int $playerId): Collection;

    public function createNote(array $data): PlayerNote;
}
