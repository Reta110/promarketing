<?php

namespace Tests\Feature;

use App\Livewire\PlayersIndex;
use App\Livewire\UserPermissions;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class CreatePlayerTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_with_permission_can_create_player(): void
    {
        $author = User::factory()->withCreatePlayersPermission()->create();

        Livewire::actingAs($author)
            ->test(PlayersIndex::class)
            ->call('toggleCreateForm')
            ->set('name', 'Nuevo Jugador')
            ->set('email', 'nuevo@example.com')
            ->set('gender', 'male')
            ->set('age', '25')
            ->set('sport', 'Fútbol')
            ->call('createPlayer')
            ->assertHasNoErrors()
            ->assertRedirect(route('players.show', User::where('email', 'nuevo@example.com')->first()));

        $this->assertDatabaseHas('users', [
            'name' => 'Nuevo Jugador',
            'email' => 'nuevo@example.com',
            'gender' => 'male',
            'age' => 25,
            'sport' => 'Fútbol',
            'is_admin' => false,
            'can_create_player_notes' => false,
            'can_create_players' => false,
        ]);
    }

    public function test_user_without_permission_cannot_create_player(): void
    {
        $user = User::factory()->create();

        Livewire::actingAs($user)
            ->test(PlayersIndex::class)
            ->set('name', 'Unauthorized Player')
            ->set('email', 'unauthorized@example.com')
            ->call('createPlayer')
            ->assertForbidden();

        $this->assertDatabaseMissing('users', [
            'email' => 'unauthorized@example.com',
        ]);
    }

    public function test_duplicate_email_fails_validation(): void
    {
        $author = User::factory()->withCreatePlayersPermission()->create();
        User::factory()->create(['email' => 'existing@example.com']);

        Livewire::actingAs($author)
            ->test(PlayersIndex::class)
            ->set('name', 'Duplicate Player')
            ->set('email', 'existing@example.com')
            ->call('createPlayer')
            ->assertHasErrors(['email']);
    }

    public function test_user_without_permission_does_not_see_create_player_button(): void
    {
        $user = User::factory()->create();

        Livewire::actingAs($user)
            ->test(PlayersIndex::class)
            ->assertDontSee(__('New Player'));
    }

    public function test_user_with_permission_sees_create_player_button(): void
    {
        $user = User::factory()->withCreatePlayersPermission()->create();

        Livewire::actingAs($user)
            ->test(PlayersIndex::class)
            ->assertSee(__('New Player'));
    }

    public function test_admin_can_toggle_user_create_players_permission(): void
    {
        $admin = User::factory()->admin()->create();
        $user = User::factory()->create([
            'can_create_players' => false,
        ]);

        Livewire::actingAs($admin)
            ->test(UserPermissions::class)
            ->call('toggleCanCreatePlayers', $user->id);

        $this->assertTrue($user->fresh()->can_create_players);

        Livewire::actingAs($admin)
            ->test(UserPermissions::class)
            ->call('toggleCanCreatePlayers', $user->id);

        $this->assertFalse($user->fresh()->can_create_players);
    }
}
