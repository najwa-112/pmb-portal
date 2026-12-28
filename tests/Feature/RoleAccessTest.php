<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Tests\TestCase;

class RoleAccessTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array<string, string>
     */
    private function contentRoutes(): array
    {
        return [
            'berita' => route('admin.news.index'),
            'pengumuman' => route('admin.announcements.index'),
            'program studi' => route('admin.study-programs.index'),
            'fasilitas' => route('admin.facilities.index'),
        ];
    }

    /**
     * @return array<string, string>
     */
    private function adminOnlyRoutes(): array
    {
        return [
            'jalur seleksi' => route('admin.admission-paths.index'),
            'data minat' => route('admin.inquiries.index'),
            'manajemen pengguna' => route('admin.users.index'),
        ];
    }

    public function test_guests_are_redirected_to_login_for_admin_routes(): void
    {
        foreach (array_merge([route('admin.access')], $this->contentRoutes(), $this->adminOnlyRoutes()) as $url) {
            $this->get($url)->assertRedirect(route('login'));
        }
    }

    public function test_admin_can_access_every_admin_route(): void
    {
        $admin = User::factory()->admin()->create();

        foreach (array_merge([route('admin.access')], $this->contentRoutes(), $this->adminOnlyRoutes()) as $url) {
            $this->actingAs($admin)->get($url)->assertOk();
        }
    }

    public function test_editor_can_access_allowed_content_modules(): void
    {
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)->get(route('admin.access'))->assertOk();

        foreach ($this->contentRoutes() as $url) {
            $this->actingAs($editor)->get($url)->assertOk();
        }
    }

    public function test_editor_gets_forbidden_on_user_management(): void
    {
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)
            ->get(route('admin.users.index'))
            ->assertForbidden();
    }

    public function test_editor_gets_forbidden_on_admission_paths(): void
    {
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)
            ->get(route('admin.admission-paths.index'))
            ->assertForbidden();
    }

    public function test_editor_gets_forbidden_on_inquiries(): void
    {
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)
            ->get(route('admin.inquiries.index'))
            ->assertForbidden();
    }

    public function test_editor_does_not_see_admin_only_menu_links(): void
    {
        $editor = User::factory()->editor()->create();

        $response = $this->actingAs($editor)->get(route('admin.access'));

        $response->assertOk()
            ->assertSee('Berita')
            ->assertSee('Pengumuman')
            ->assertSee('Program Studi')
            ->assertSee('Fasilitas')
            ->assertDontSee('Manajemen Pengguna')
            ->assertDontSee(route('admin.users.index'), false)
            ->assertDontSee(route('admin.admission-paths.index'), false)
            ->assertDontSee(route('admin.inquiries.index'), false);
    }

    public function test_gate_manage_users_allows_admin_and_denies_editor(): void
    {
        $this->assertTrue(Gate::forUser(User::factory()->admin()->create())->allows('manage-users'));
        $this->assertFalse(Gate::forUser(User::factory()->editor()->create())->allows('manage-users'));
    }
}
