<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AccountTest extends TestCase
{
    use RefreshDatabase;

    public function test_register(): void
    {
        $input = ['name' => 'Budi', 'email' => 'budi@example.com', 'password' => 'rahasia123', 'password_confirmation' => 'rahasia123', 'role' => 'admin'];
        $this->get('/register')->assertOk();
        $this->post('/register', ['password_confirmation' => 'beda'] + $input)->assertSessionHasErrors('password');
        $this->post('/register', $input)->assertRedirect(route('dashboard'));

        $user = User::first();
        $this->assertAuthenticatedAs($user);
        $this->assertTrue(Hash::check('rahasia123', $user->password));
        $this->assertSame('staff', $user->role); // role dari form diabaikan

        auth()->logout();
        $this->post('/register', $input)->assertSessionHasErrors('email');
    }

    public function test_change_password(): void
    {
        $user = User::factory()->create(['password' => Hash::make('lama12345')]);
        $this->actingAs($user)->get('/password')->assertOk();
        $new = ['password' => 'baru12345', 'password_confirmation' => 'baru12345'];

        $this->put('/password', ['current_password' => 'salah'] + $new)->assertSessionHasErrors('current_password');
        $this->put('/password', ['current_password' => 'lama12345'] + $new)->assertSessionHasNoErrors();

        $this->assertTrue(Hash::check('baru12345', $user->fresh()->password));
    }
}
