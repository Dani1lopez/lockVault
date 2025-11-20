<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\VaultEntry;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Crypt;
use Tests\TestCase;

class VaultEntryTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_view_vault_entries()
    {
        $user = User::factory()->create();
        $entry = $user->vaultEntries()->create([
            'service_name' => 'Netflix',
            'encrypted_password' => Crypt::encryptString('password123'),
        ]);

        $response = $this->actingAs($user)->get(route('vault.index'));

        $response->assertStatus(200);
        $response->assertSee('Netflix');
    }

    public function test_user_can_create_vault_entry()
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('vault.store'), [
            'service_name' => 'Spotify',
            'username' => 'user@example.com',
            'url' => 'https://spotify.com',
            'password' => 'SecurePass123!',
            'notes' => 'My music',
        ]);

        $response->assertRedirect(route('vault.index'));
        $this->assertDatabaseHas('vault_entries', [
            'service_name' => 'Spotify',
            'username' => 'user@example.com',
        ]);

        $entry = VaultEntry::where('service_name', 'Spotify')->first();
        $this->assertNotEquals('SecurePass123!', $entry->encrypted_password);
        $this->assertEquals('SecurePass123!', Crypt::decryptString($entry->encrypted_password));
    }

    public function test_user_can_update_vault_entry()
    {
        $user = User::factory()->create();
        $entry = $user->vaultEntries()->create([
            'service_name' => 'Old Service',
            'encrypted_password' => Crypt::encryptString('OldPass123!'),
        ]);

        $response = $this->actingAs($user)->put(route('vault.update', $entry), [
            'service_name' => 'New Service',
            'password' => 'NewPass456@',
        ]);

        $response->assertRedirect(route('vault.index'));
        $entry->refresh();
        $this->assertEquals('New Service', $entry->service_name);
        $this->assertEquals('NewPass456@', Crypt::decryptString($entry->encrypted_password));
    }

    public function test_user_can_delete_vault_entry()
    {
        $user = User::factory()->create();
        $entry = $user->vaultEntries()->create([
            'service_name' => 'To Delete',
            'encrypted_password' => Crypt::encryptString('pass'),
        ]);

        $response = $this->actingAs($user)->delete(route('vault.destroy', $entry));

        $response->assertRedirect(route('vault.index'));
        $this->assertDatabaseMissing('vault_entries', ['id' => $entry->id]);
    }

    public function test_user_cannot_access_others_entries()
    {
        $user1 = User::factory()->create();
        $user2 = User::factory()->create();

        $entry = $user1->vaultEntries()->create([
            'service_name' => 'User1 Secret',
            'encrypted_password' => Crypt::encryptString('pass'),
        ]);

        $response = $this->actingAs($user2)->get(route('vault.edit', $entry));
        $response->assertStatus(403);

        $response = $this->actingAs($user2)->put(route('vault.update', $entry), [
            'service_name' => 'Hacked',
        ]);
        $response->assertStatus(403);

        $response = $this->actingAs($user2)->delete(route('vault.destroy', $entry));
        $response->assertStatus(403);
    }
}
