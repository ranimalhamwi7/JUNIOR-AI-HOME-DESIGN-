<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ClientProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_client_profile(): void
    {
        $this->get('/client/profile')->assertRedirect('/login');
    }

    public function test_non_client_role_cannot_access_client_profile(): void
    {
        $engineer = User::factory()->create(['role' => 'engineer']);

        $this->actingAs($engineer, 'web')
            ->get('/client/profile')
            ->assertStatus(403);
    }

    public function test_client_can_view_own_profile_without_exposing_password(): void
    {
        $user = User::factory()->create([
            'name' => 'Nadia Mansoor',
            'email' => 'nadia@example.com',
            'phone' => '0912345678',
            'role' => 'client',
            'password' => 'SecretPass123',
        ]);

        Client::create([
            'user_id' => $user->getKey(),
            'city' => 'Damascus',
            'preferred_style' => 'Warm Minimalist',
        ]);

        $response = $this->actingAs($user, 'web')->get('/client/profile');

        $response->assertOk()
            ->assertSee('Nadia Mansoor')
            ->assertSee('nadia@example.com')
            ->assertDontSee('SecretPass123');
    }

    public function test_client_can_update_profile_and_client_record(): void
    {
        $user = User::factory()->create([
            'name' => 'Old Name',
            'email' => 'old@example.com',
            'phone' => '0911111111',
            'role' => 'client',
        ]);

        $response = $this->actingAs($user, 'web')
            ->putJson('/client/profile', [
                'name' => 'نادية المنصور',
                'email' => 'new@example.com',
                'phone' => '0998765432',
                'city' => 'دمشق',
                'preferred_style' => 'Modern Minimalist',
            ]);

        $response->assertOk();

        $this->assertDatabaseHas('users', [
            'user_id' => $user->getKey(),
            'name' => 'نادية المنصور',
            'email' => 'new@example.com',
            'phone' => '0998765432',
            'role' => 'client',
        ]);

        $this->assertDatabaseHas('clients', [
            'user_id' => $user->getKey(),
            'city' => 'دمشق',
            'preferred_style' => 'Modern Minimalist',
        ]);
    }

    public function test_duplicate_email_and_invalid_phone_are_rejected(): void
    {
        $other = User::factory()->create(['email' => 'taken@example.com', 'role' => 'client']);
        $user = User::factory()->create(['email' => 'mine@example.com', 'role' => 'client']);

        $this->actingAs($user, 'web')
            ->putJson('/client/profile', [
                'name' => 'Valid Name',
                'email' => $other->email,
                'phone' => '123456',
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['email', 'phone']);
    }

    public function test_password_update_requires_valid_current_password(): void
    {
        $user = User::factory()->create([
            'role' => 'client',
            'password' => 'CurrentPass123',
        ]);

        $this->actingAs($user, 'web')
            ->putJson('/client/profile/password', [
                'current_password' => 'WrongPass',
                'password' => 'NewPass1234',
                'password_confirmation' => 'NewPass1234',
            ])
            ->assertStatus(422);

        $this->actingAs($user, 'web')
            ->putJson('/client/profile/password', [
                'current_password' => 'CurrentPass123',
                'password' => 'NewPass1234',
                'password_confirmation' => 'NewPass1234',
            ])
            ->assertOk();

        $user->refresh();
        $this->assertTrue(Hash::check('NewPass1234', $user->password));
    }
}
