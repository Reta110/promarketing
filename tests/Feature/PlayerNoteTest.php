<?php

namespace Tests\Feature;

use App\Livewire\PlayerNotes;
use App\Livewire\PlayersIndex;
use App\Livewire\UserPermissions;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class PlayerNoteTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_can_save_a_player_note_to_the_database(): void
    {
        $author = User::factory()->withPlayerNotesPermission()->create();
        $player = User::factory()->create();

        Livewire::actingAs($author)
            ->test(PlayerNotes::class, ['playerId' => $player->id])
            ->set('content', 'Observación de prueba')
            ->call('saveNote')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('player_notes', [
            'player_id' => $player->id,
            'author_id' => $author->id,
            'content' => 'Observación de prueba',
        ]);
    }

    public function test_user_without_permission_cannot_save_a_player_note(): void
    {
        $author = User::factory()->create();
        $player = User::factory()->create();

        Livewire::actingAs($author)
            ->test(PlayerNotes::class, ['playerId' => $player->id])
            ->set('content', 'Unauthorized note')
            ->call('saveNote')
            ->assertForbidden();

        $this->assertDatabaseMissing('player_notes', [
            'player_id' => $player->id,
            'author_id' => $author->id,
        ]);
    }

    public function test_user_without_permission_does_not_see_create_note_form(): void
    {
        $user = User::factory()->create();
        $player = User::factory()->create();

        Livewire::actingAs($user)
            ->test(PlayerNotes::class, ['playerId' => $player->id])
            ->assertDontSee(__('Save Note'));
    }

    public function test_admin_can_toggle_user_player_notes_permission(): void
    {
        $admin = User::factory()->admin()->create();
        $user = User::factory()->create([
            'can_create_player_notes' => false,
        ]);

        Livewire::actingAs($admin)
            ->test(UserPermissions::class)
            ->call('toggleCanCreatePlayerNotes', $user->id);

        $this->assertTrue($user->fresh()->can_create_player_notes);

        Livewire::actingAs($admin)
            ->test(UserPermissions::class)
            ->call('toggleCanCreatePlayerNotes', $user->id);

        $this->assertFalse($user->fresh()->can_create_player_notes);
    }

    public function test_players_index_filters_by_name(): void
    {
        $viewer = User::factory()->create();
        $matchingPlayer = User::factory()->create(['name' => 'Alice Player']);
        User::factory()->create(['name' => 'Bob Player']);

        Livewire::actingAs($viewer)
            ->test(PlayersIndex::class)
            ->set('search', 'Alice')
            ->assertSee('Alice Player')
            ->assertDontSee('Bob Player');
    }
}
