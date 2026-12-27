<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class AdminAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_admin_login_page_is_available_without_public_registration(): void
    {
        $this->get(route('admin.login'))->assertOk()->assertSee('Admin sign in');
        $this->assertFalse(Route::has('register'));
        $this->get('/register')->assertNotFound();
    }

    public function test_guest_is_redirected_to_admin_login_from_dashboard(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));
    }

    public function test_admin_can_sign_in_and_session_id_is_regenerated(): void
    {
        $admin = User::factory()->admin()->create(['email' => 'admin@example.com', 'password' => 'correct-password']);
        $oldSessionId = session()->getId();

        $this->post(route('admin.login.store'), ['email' => 'ADMIN@example.com', 'password' => 'correct-password'])
            ->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin);
        $this->assertNotSame($oldSessionId, session()->getId());
        $this->get(route('admin.dashboard'))->assertOk()->assertSee('Administration');
    }

    public function test_invalid_credentials_do_not_authenticate(): void
    {
        User::factory()->admin()->create(['email' => 'admin@example.com', 'password' => 'correct-password']);

        $this->from(route('admin.login'))
            ->post(route('admin.login.store'), ['email' => 'admin@example.com', 'password' => 'incorrect-password'])
            ->assertRedirect(route('admin.login'))
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_non_admin_account_cannot_sign_in_or_access_admin_area(): void
    {
        $user = User::factory()->create(['email' => 'member@example.com', 'password' => 'correct-password']);

        $this->from(route('admin.login'))
            ->post(route('admin.login.store'), ['email' => 'member@example.com', 'password' => 'correct-password'])
            ->assertRedirect(route('admin.login'))
            ->assertSessionHasErrors('email');

        $this->assertGuest();
        $this->actingAs($user)->get(route('admin.dashboard'))->assertForbidden();
    }

    public function test_login_attempts_are_limited_by_email_and_ip(): void
    {
        $key = 'admin-login:'.sha1('admin@example.com|127.0.0.1');
        RateLimiter::clear($key);

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->post(route('admin.login.store'), ['email' => 'admin@example.com', 'password' => 'wrong-password']);
        }

        $this->from(route('admin.login'))
            ->post(route('admin.login.store'), ['email' => 'admin@example.com', 'password' => 'wrong-password'])
            ->assertSessionHasErrors('email');

        $this->assertTrue(RateLimiter::tooManyAttempts($key, 5));
    }

    public function test_login_attempts_are_also_limited_across_email_addresses_per_ip(): void
    {
        $ipKey = 'admin-login-ip:'.sha1('127.0.0.1');
        RateLimiter::clear($ipKey);

        for ($attempt = 0; $attempt < 20; $attempt++) {
            $this->post(route('admin.login.store'), [
                'email' => 'unknown-'.$attempt.'@example.com',
                'password' => 'wrong-password',
            ]);
        }

        $this->assertTrue(RateLimiter::tooManyAttempts($ipKey, 20));

        $this->from(route('admin.login'))
            ->post(route('admin.login.store'), [
                'email' => 'another-unknown@example.com',
                'password' => 'wrong-password',
            ])
            ->assertRedirect(route('admin.login'))
            ->assertSessionHasErrors('email');
    }

    public function test_logout_ends_the_admin_session(): void
    {
        $this->actingAs(User::factory()->admin()->create());
        $oldSessionId = session()->getId();

        $this->post(route('admin.logout'))->assertRedirect(route('admin.login'));

        $this->assertGuest();
        $this->assertNotSame($oldSessionId, session()->getId());
        $this->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));
    }

    public function test_new_users_are_not_administrators_by_default(): void
    {
        $user = User::factory()->create();

        $this->assertSame('user', $user->role);
        $this->assertFalse($user->isAdmin());
    }

    public function test_mass_assignment_cannot_promote_a_user_to_administrator(): void
    {
        $user = User::factory()->create();

        $user->fill(['role' => 'admin'])->save();
        $user->refresh();

        $this->assertSame('user', $user->role);
        $this->assertFalse($user->isAdmin());
    }

    public function test_interactive_command_creates_an_admin_without_exposing_password(): void
    {
        $this->artisan('slmidi:make-admin')
            ->expectsQuestion('Administrator name', 'SLmidi Administrator')
            ->expectsQuestion('Administrator email', 'OWNER@example.com')
            ->expectsQuestion('Administrator password', 'a-very-secure-password')
            ->expectsQuestion('Confirm administrator password', 'a-very-secure-password')
            ->expectsOutputToContain('Administrator account created successfully.')
            ->assertSuccessful();

        $admin = User::where('email', 'owner@example.com')->firstOrFail();
        $this->assertSame('admin', $admin->role);
        $this->assertTrue(password_verify('a-very-secure-password', $admin->password));
    }
}
