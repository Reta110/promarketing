<?php

namespace App\Providers;

use App\Contracts\Repositories\PlayerNoteRepositoryInterface;
use App\Contracts\Repositories\PlayerRepositoryInterface;
use App\Repositories\PlayerNoteRepository;
use App\Repositories\PlayerRepository;
use Illuminate\Support\ServiceProvider;

class RepositoryServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(PlayerNoteRepositoryInterface::class, PlayerNoteRepository::class);
        $this->app->bind(PlayerRepositoryInterface::class, PlayerRepository::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
