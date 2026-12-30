<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class SessionAuthenticationTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('users', function (Blueprint $table): void {
            $table->id('user_id');
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');
            $table->string('phone')->nullable();
            $table->enum('role', ['client', 'engineer', 'company', 'admin']);
            $table->timestamps();
        });

        Schema::create('clients', function (Blueprint $table): void {
            $table->id('client_id');
            $table->string('city')->nullable();
            $table->string('preferred_style')->nullable();
            $table->foreignId('user_id')->constrained('users', 'user_id');
            $table->timestamps();
        });
    }

    public function test_auth_pages_render_the_session_endpoints_and_csrf_handling(): void
    {
        $this->withoutVite();

        $this->get('/login')
            ->assertOk()
            ->assertSee('X-CSRF-TOKEN')
            ->assertSee('ARCHORA Architectural Platform')
            ->assertSee('family=Tajawal', false)
            ->assertSee("credentials: 'same-origin'", false);

        $this->get('/register')
            ->assertOk()
            ->assertSee('X-CSRF-TOKEN')
            ->assertSee('ARCHORA Architectural Platform')
            ->assertSee('dir="auto"', false)
            ->assertSee("credentials: 'same-origin'", false);
    }

    public function test_guest_layout_dashboard_link_uses_the_authenticated_role_route(): void
    {
        $this->withoutVite();

        foreach ([
            'client' => 'client.dashboard',
            'engineer' => 'engineer.dashboard',
            'company' => 'company.dashboard',
            'admin' => 'admin.dashboard',
        ] as $role => $routeName) {
            $user = User::create([
                'name' => ucfirst($role) . ' User',
                'email' => $role . '@example.com',
                'password' => Hash::make('Password123!'),
                'role' => $role,
            ]);

            $this->actingAs($user)
                ->get('/login')
                ->assertOk()
                ->assertSee('href="' . route($routeName) . '"', false);
        }
    }

    public function test_landing_english_sections_and_project_ctas_are_consistent(): void
    {
        $this->withoutVite();

        $this->get('/')
            ->assertOk()
            ->assertSee('dir="ltr"', false)
            ->assertSee('href="' . route('register') . '"', false);

        $client = User::create([
            'name' => 'Landing Client',
            'email' => 'landing-client@example.com',
            'password' => Hash::make('Password123!'),
            'role' => 'client',
        ]);

        $this->actingAs($client)
            ->get('/')
            ->assertOk()
            ->assertSee('href="' . url('/create-project') . '"', false);
    }

    public function test_browser_guests_are_redirected_to_login_for_role_protected_pages(): void
    {
        $this->get(route('client.dashboard'))
            ->assertRedirect(route('login'));
    }

    public function test_locale_is_saved_in_session_and_applied_to_layouts(): void
    {
        $this->withoutVite();

        $this->from('/login')
            ->post(route('locale.update'), ['locale' => 'ar'])
            ->assertRedirect('/login')
            ->assertSessionHas('locale', 'ar');

        $this->get('/login')
            ->assertOk()
            ->assertSee('lang="ar"', false)
            ->assertSee('dir="rtl"', false);

        $client = User::create([
            'name' => 'Locale Test Client',
            'email' => 'locale-client@example.com',
            'password' => Hash::make('Password123!'),
            'role' => 'client',
        ]);

        $this->actingAs($client)
            ->get(route('client.dashboard'))
            ->assertOk()
            ->assertSee('lang="ar"', false)
            ->assertSee('dir="rtl"', false);
    }

    public function test_locale_route_rejects_unsupported_locales(): void
    {
        $this->from('/login')
            ->post(route('locale.update'), ['locale' => 'fr'])
            ->assertSessionHasErrors('locale')
            ->assertSessionMissing('locale');
    }

    public function test_login_authenticates_with_a_session_and_returns_role_redirect(): void
    {
        $user = User::create([
            'name' => 'Test User',
            'email' => 'client@example.com',
            'password' => Hash::make('Password123!'),
            'role' => 'client',
        ]);

        $response = $this->postJson('/login', [
            'email' => 'client@example.com',
            'password' => 'Password123!',
        ]);

        $response
            ->assertOk()
            ->assertJsonPath('user.user_id', $user->user_id)
            ->assertJsonPath('user.role', 'client')
            ->assertJsonPath('redirect_url', route('client.dashboard'))
            ->assertJsonMissingPath('token');

        $this->assertAuthenticatedAs($user, 'web');
    }

    public function test_client_dashboard_renders_for_clients_and_rejects_other_roles(): void
    {
        $this->withoutVite();

        $clientUser = User::create([
            'name' => 'Test Client',
            'email' => 'client@example.com',
            'password' => Hash::make('Password123!'),
            'role' => 'client',
        ]);
        \App\Models\Client::create([
            'user_id' => $clientUser->getKey(),
            'city' => 'Damascus',
            'preferred_style' => 'Modern',
        ]);

        $this->actingAs($clientUser)
            ->get(route('client.dashboard'))
            ->assertOk()
            ->assertSee('Client Workspace')
            ->assertSee('ARCHORA Client Workspace')
            ->assertSee('ARCHORA Architectural Platform')
            ->assertSee(route('client.projects.create'), false)
            ->assertSee(route('client.projects.index'), false)
            ->assertSee(route('client.ai.chat'), false)
            ->assertSee('Open AI Assistant')
            ->assertSee('Project Requests')
            ->assertSee('Manage profile')
            ->assertSee(route('client.profile'), false)
            ->assertSee('View Details')
            ->assertSee('Damascus')
            ->assertSee('clientDashboardPage')
            ->assertSee('resourceStatus', false)
            ->assertSee('failedResources', false)
            ->assertSee("Some workspace data couldn't be loaded. Click Retry to try again.", false)
            ->assertSee('Refreshing...', false);

        $engineer = User::create([
            'name' => 'Test Engineer',
            'email' => 'engineer@example.com',
            'password' => Hash::make('Password123!'),
            'role' => 'engineer',
        ]);

        $this->actingAs($engineer)
            ->get(route('client.dashboard'))
            ->assertForbidden()
            ->assertSee('Access Denied');

        $this->actingAs($engineer)
            ->getJson(route('client.dashboard'))
            ->assertForbidden()
            ->assertJson([
                'message' => 'You are not authorized to access this resource.',
            ]);

        $this->actingAs($engineer)
            ->withHeader('X-Requested-With', 'XMLHttpRequest')
            ->get(route('client.dashboard'))
            ->assertForbidden()
            ->assertJson([
                'message' => 'You are not authorized to access this resource.',
            ]);
    }

    public function test_registration_creates_a_client_and_authenticates_the_user(): void
    {
        $response = $this->postJson('/register', [
            'name' => 'Test User',
            'email' => 'new-client@example.com',
            'phone' => '0912345678',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
            'city' => 'Damascus',
            'preferred_style' => 'Modern',
        ]);

        $response->assertCreated()
            ->assertJsonPath('user.role', 'client')
            ->assertJsonPath('redirect_url', route('client.dashboard'))
            ->assertJsonMissingPath('token');

        $this->assertAuthenticated('web');
        $this->assertDatabaseHas('clients', [
            'user_id' => $response->json('user.user_id'),
            'city' => 'Damascus',
            'preferred_style' => 'Modern',
        ]);
    }

    public function test_logout_invalidates_the_authenticated_session(): void
    {
        $user = User::create([
            'name' => 'Test User',
            'email' => 'client@example.com',
            'password' => Hash::make('Password123!'),
            'role' => 'client',
        ]);

        Auth::login($user);

        $this->postJson('/logout')
            ->assertOk()
            ->assertJsonPath('message', 'Logout successful.');

        $this->assertGuest('web');
    }

    public function test_browser_logout_redirects_to_the_landing_page(): void
    {
        $user = User::create([
            'name' => 'Test User',
            'email' => 'client@example.com',
            'password' => Hash::make('Password123!'),
            'role' => 'client',
        ]);

        Auth::login($user);

        $this->post('/logout')
            ->assertRedirect('/');

        $this->assertGuest('web');
    }
}
