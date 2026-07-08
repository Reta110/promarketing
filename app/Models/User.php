<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'is_admin', 'can_create_player_notes', 'can_create_players', 'gender', 'age', 'sport'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_admin' => 'boolean',
            'can_create_player_notes' => 'boolean',
            'can_create_players' => 'boolean',
            'age' => 'integer',
        ];
    }

    public function genderLabel(): ?string
    {
        return match ($this->gender) {
            'male' => __('Male'),
            'female' => __('Female'),
            default => null,
        };
    }

    public function playerNotes(): HasMany
    {
        return $this->hasMany(PlayerNote::class, 'player_id');
    }

    public function authoredPlayerNotes(): HasMany
    {
        return $this->hasMany(PlayerNote::class, 'author_id');
    }
}
