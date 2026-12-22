<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class UserApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_users_api_requires_authentication(): void
    {
        $this->getJson('/api/users')->assertStatus(401);
    }

    public function test_users_api_returns_all_users(): void
    {
        Sanctum::actingAs(User::factory()->create());
        User::factory()->count(2)->create();

        $this->getJson('/api/users')
            ->assertStatus(200)
            ->assertJsonCount(3);
    }

    public function test_it_can_delete_a_user(): void
    {
        Sanctum::actingAs(User::factory()->create());
        $user = User::factory()->create();

        $this->deleteJson("/api/users/{$user->id}")
            ->assertStatus(200)
            ->assertJson(['message' => 'User deleted successfully']);

        $this->assertDatabaseMissing('users', ['id' => $user->id]);
    }

    public function test_it_can_update_a_user(): void
    {
        Sanctum::actingAs(User::factory()->create());
        $user = User::factory()->create([
            'name' => 'John Doe',
            'email' => 'john@example.com',
        ]);

        $this->putJson("/api/users/{$user->id}", [
            'name' => 'Jane Doe',
            'email' => 'jane@example.com',
        ])
            ->assertStatus(200)
            ->assertJson(['message' => 'User updated successfully']);

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Jane Doe',
            'email' => 'jane@example.com',
        ]);
    }

    public function test_update_rejects_an_email_taken_by_another_user(): void
    {
        Sanctum::actingAs(User::factory()->create(['email' => 'taken@example.com']));
        $user = User::factory()->create();

        $this->putJson("/api/users/{$user->id}", [
            'name' => 'Someone',
            'email' => 'taken@example.com',
        ])
            ->assertStatus(422)
            ->assertJsonValidationErrors('email');
    }
}
