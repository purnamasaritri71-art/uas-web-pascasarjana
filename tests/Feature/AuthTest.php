<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_from_admin_pages(): void
    {
        $this->get('/admin/dashboard')->assertRedirect('/login');
        $this->get('/admin/users')->assertRedirect('/login');
        $this->post('/logout')->assertRedirect('/login');
    }

    public function test_admin_can_log_in_and_access_dashboard(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->post('/login', [
            'email' => $admin->email,
            'password' => 'password',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);
        $this->get('/admin/dashboard')->assertOk()->assertSee('Dashboard Pengelola');
    }

    public function test_editor_can_log_in_and_access_dashboard(): void
    {
        $editor = User::factory()->editor()->create();

        $response = $this->post('/login', [
            'email' => $editor->email,
            'password' => 'password',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($editor);
        $this->get('/admin/dashboard')->assertOk();
    }

    public function test_admin_can_access_user_management(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->get('/admin/users')
            ->assertOk()
            ->assertSee('Kelola Pengguna');
    }

    public function test_editor_gets_403_on_user_management(): void
    {
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)->get('/admin/users')->assertForbidden();
        $this->actingAs($editor)->get(route('admin.kelola-data', ['modul' => 'pengguna']))->assertForbidden();
        $this->assertTrue(Gate::forUser($editor)->denies('viewAny', User::class));
        $this->assertTrue(Gate::forUser($editor)->denies('manage', User::class));
    }

    public function test_editor_gets_403_on_admin_only_modules(): void
    {
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)->get(route('admin.kelola-data', ['modul' => 'prodi']))->assertForbidden();
        $this->actingAs($editor)->get(route('admin.kelola-data', ['modul' => 'fasilitas']))->assertForbidden();
    }

    public function test_editor_can_access_allowed_content_modules(): void
    {
        $editor = User::factory()->editor()->create();

        foreach (['berita', 'pengumuman', 'seminar'] as $modul) {
            $this->actingAs($editor)->get(route('admin.kelola-data', ['modul' => $modul]))->assertOk();
        }
    }

    public function test_authenticated_user_can_log_out(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post('/logout')
            ->assertRedirect(route('login'));

        $this->assertGuest();
        $this->get('/admin/dashboard')->assertRedirect('/login');
    }

    public function test_login_attempts_are_rate_limited(): void
    {
        $user = User::factory()->admin()->create();
        $payload = ['email' => $user->email, 'password' => 'salah'];

        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', $payload)->assertSessionHasErrors('email');
        }

        $this->post('/login', $payload)->assertStatus(429);
    }

    public function test_public_registration_is_not_available(): void
    {
        $this->get('/register')->assertNotFound();
        $this->post('/register')->assertNotFound();
    }

    public function test_login_page_includes_csrf_token(): void
    {
        $this->get('/login')->assertOk()->assertSee('_token', false);
    }
}
