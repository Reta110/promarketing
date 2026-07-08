<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\View\View;

class PlayerController extends Controller
{
    public function show(User $player): View
    {
        return view('players.show', [
            'player' => $player,
        ]);
    }
}
