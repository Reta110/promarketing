<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::define('create-player-notes', fn (User $user): bool =>
            $user->is_admin || $user->can_create_player_notes
        );

        Gate::define('create-players', fn (User $user): bool =>
            $user->is_admin || $user->can_create_players
        );

        Gate::define('manage-user-permissions', fn (User $user): bool =>
            $user->is_admin
        );
    }
}
