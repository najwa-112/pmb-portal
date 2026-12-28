<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_can_open_login_page(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertSee('Masuk ke Halaman Admin')
            ->assertSee('name="email"', false)
            ->assertSee('name="password"', false)
            ->assertSeeHtml('method="POST" action="'.route('login').'"');
    }

    public function test_admin_can_login_successfully(): void
    {
        $admin = User::factory()->admin()->create([
            'email' => 'admin@poliban.test',
        ]);

        $this->post('/login', [
            'email' => 'admin@poliban.test',
            'password' => 'password',
        ])->assertRedirect(route('admin.access'));

        $this->assertAuthenticatedAs($admin);
    }

    public function test_editor_can_login_successfully(): void
    {
        $editor = User::factory()->editor()->create([
            'email' => 'editor@poliban.test',
        ]);

        $this->post('/login', [
            'email' => 'editor@poliban.test',
            'password' => 'password',
        ])->assertRedirect(route('admin.access'));

        $this->assertAuthenticatedAs($editor);
    }

    public function test_login_fails_with_incorrect_password(): void
    {
        User::factory()->admin()->create([
            'email' => 'admin@poliban.test',
        ]);

        $this->from('/login')
            ->post('/login', [
                'email' => 'admin@poliban.test',
                'password' => 'password-salah',
            ])
            ->assertRedirect('/login')
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_login_fails_for_unregistered_email(): void
    {
        $this->from('/login')
            ->post('/login', [
                'email' => 'tidakada@poliban.test',
                'password' => 'password',
            ])
            ->assertRedirect('/login')
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_login_rejects_empty_credentials(): void
    {
        $this->from('/login')
            ->post('/login', [])
            ->assertRedirect('/login')
            ->assertSessionHasErrors(['email', 'password']);

        $this->assertGuest();
    }

    public function test_authenticated_user_is_redirected_away_from_login_page(): void
    {
        $this->actingAs(User::factory()->admin()->create())
            ->get('/login')
            ->assertRedirect(route('admin.access'));
    }

    public function test_logout_ends_session_and_protects_admin_area(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post('/logout')
            ->assertRedirect(route('login'))
            ->assertSessionHas('status');

        $this->assertGuest();

        $this->get('/admin')->assertRedirect(route('login'));
    }

    public function test_password_is_stored_hashed_not_plain_text(): void
    {
        $user = User::factory()->create(['password' => 'rahasia-panjang']);

        $this->assertNotSame('rahasia-panjang', $user->password);
        $this->assertTrue(password_verify('rahasia-panjang', $user->password));
    }
}
