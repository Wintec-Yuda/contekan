<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_and_logout(): void
    {
        $user = User::factory()->create(['email' => 'staff@example.com']);

        $this->get(route('dashboard'))->assertRedirect(route('login'));
        $this->get(route('login'))->assertOk();

        $this->post('/login', ['email' => 'staff@example.com', 'password' => 'salah'])->assertSessionHasErrors(['email' => 'Email atau password salah.']);
        $this->assertGuest();

        $this->post('/login', ['email' => 'staff@example.com', 'password' => 'password'])->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);

        $this->get(route('dashboard'))->assertSee($user->name)->assertDontSee('Kelola pengguna');
        $this->post(route('logout'))->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_too_many_attempts(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', ['email' => 'a@example.com', 'password' => 'salah'])->assertRedirect();
        }

        $this->post('/login', ['email' => 'a@example.com', 'password' => 'salah'])->assertTooManyRequests();
    }

    public function test_only_admin_opens_users(): void
    {
        $this->get(route('users.index'))->assertRedirect(route('login'));
        $this->actingAs(User::factory()->create())->get(route('users.index'))->assertForbidden();

        $admin = User::factory()->admin()->create();
        $this->actingAs($admin)->get(route('users.index'))->assertOk()->assertSee('(admin)');
        $this->actingAs($admin)->get(route('dashboard'))->assertSee('Kelola pengguna');
    }

    public function test_role_cannot_be_mass_assigned(): void
    {
        $user = User::create(['name' => 'A', 'email' => 'a@example.com', 'password' => 'password', 'role' => 'admin']);

        $this->assertSame('staff', $user->fresh()->role);
    }
}
